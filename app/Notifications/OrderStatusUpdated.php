<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public $transaction;
    public $oldStatus;
    public $newStatus;

    public function __construct(Transaction $transaction, $oldStatus, $newStatus)
    {
        $this->transaction = $transaction;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $statusLabels = [
            'pending' => 'Menunggu',
            'processed' => 'Diproses',
            'shipped' => 'Dikirim',
            'delivered' => 'Diterima',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        $oldLabel = $statusLabels[$this->oldStatus] ?? $this->oldStatus;
        $newLabel = $statusLabels[$this->newStatus] ?? $this->newStatus;

        return (new MailMessage)
            ->subject('Status Pesanan #' . $this->transaction->id . ' Diperbarui')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Status pesanan Anda telah diperbarui.')
            ->line('Pesanan #' . $this->transaction->id . ' berubah dari **' . $oldLabel . '** menjadi **' . $newLabel . '**')
            ->line('Total: Rp ' . number_format($this->transaction->total, 0, ',', '.'))
            ->action('Lihat Pesanan', route('transactions.show', $this->transaction))
            ->line('Terima kasih telah berbelanja di Toko Bangunan.');
    }

    public function toArray($notifiable)
    {
        return [
            'transaction_id' => $this->transaction->id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
        ];
    }
}
