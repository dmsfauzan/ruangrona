<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'product_id', 'nama_pelanggan', 'email', 'telepon', 'tanggal_booking', 'bukti_pembayaran', 'status', 'invoice_no', 'payment_method', 'amount_due', 'amount_paid', 'payment_due_at'])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_EXPIRED = 'expired';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
        self::STATUS_EXPIRED,
    ];

    public const LABELS = [
        self::STATUS_PENDING => 'Menunggu Konfirmasi',
        self::STATUS_CONFIRMED => 'Dikonfirmasi',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_CANCELLED => 'Dibatalkan',
        self::STATUS_EXPIRED => 'Kedaluwarsa',
    ];

    public const METHOD_TRANSFER = 'transfer';

    public const METHOD_CASH = 'cash';

    public const PAYMENT_METHODS = [
        self::METHOD_TRANSFER => 'Transfer Bank',
        self::METHOD_CASH => 'Bayar di Studio',
    ];

    /** Status yang boleh diambil setelah status tertentu. */
    private const TRANSITIONS = [
        self::STATUS_PENDING => [self::STATUS_CONFIRMED, self::STATUS_CANCELLED, self::STATUS_EXPIRED],
        self::STATUS_CONFIRMED => [self::STATUS_COMPLETED, self::STATUS_CANCELLED],
        self::STATUS_COMPLETED => [],
        self::STATUS_CANCELLED => [],
        self::STATUS_EXPIRED => [],
    ];

    public static function label(?string $status): string
    {
        return self::LABELS[$status] ?? self::LABELS[self::STATUS_PENDING];
    }

    /**
     * @return array<string, string> map status baru => label UI
     */
    public static function allowedTransitions(?string $from): array
    {
        return array_intersect_key(
            self::LABELS,
            array_flip(self::TRANSITIONS[$from] ?? [])
        );
    }

    public static function canTransitionTo(string $from, string $to): bool
    {
        return in_array($to, self::TRANSITIONS[$from] ?? [], true);
    }

    protected function casts(): array
    {
        return [
            'tanggal_booking' => 'date',
            'amount_due' => 'integer',
            'amount_paid' => 'integer',
            'payment_due_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::LABELS[$this->status] ?? self::LABELS[self::STATUS_PENDING];
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'warning',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_CANCELLED, self::STATUS_EXPIRED => 'danger',
            default => 'secondary',
        };
    }

    public static function labelMethod(string $method): string
    {
        return self::PAYMENT_METHODS[$method] ?? self::METHOD_TRANSFER;
    }

    /** Nominal DP sesuai konfigurasi (pembulatan ke atas rupiah). */
    public static function dpAmount(int $total): int
    {
        return (int) ceil($total * config('payments.dp_percent') / 100);
    }

    /** Nomor invoice unik per hari: RR-YYYYMMDD-0001. */
    public static function nextInvoiceNumber(): string
    {
        $prefix = 'RR-'.now()->format('Ymd').'-';

        $seq = static::where('invoice_no', 'like', $prefix.'%')->count() + 1;

        do {
            $invoice = $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
            $seq++;
        } while (static::where('invoice_no', $invoice)->exists());

        return $invoice;
    }

    public function getInvoiceAttribute(): string
    {
        return $this->invoice_no ?: 'RR-'.str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function isExpiredAt(): bool
    {
        return $this->status === self::STATUS_PENDING
            && $this->payment_due_at !== null
            && $this->payment_due_at->isPast()
            && $this->bukti_pembayaran === null;
    }

    public function hasProof(): bool
    {
        return $this->bukti_pembayaran !== null;
    }

    public function amountRemaining(): int
    {
        return max(0, (int) $this->amount_due - (int) $this->amount_paid);
    }

    public function isPaid(): bool
    {
        return $this->amount_due > 0 && $this->amountRemaining() === 0;
    }
}
