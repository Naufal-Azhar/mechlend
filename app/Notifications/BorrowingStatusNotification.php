<?php

namespace App\Notifications;

use App\Models\Borrowing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BorrowingStatusNotification extends Notification
{
    use Queueable;

    public function __construct(public Borrowing $borrowing) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabels = [
            'approved' => ['Disetujui', 'success'],
            'rejected' => ['Ditolak', 'error'],
            'returned' => ['Dikembalikan', 'info'],
        ];

        [$label, $color] = $statusLabels[$this->borrowing->status] ?? [$this->borrowing->status, 'primary'];

        return (new MailMessage)
            ->subject("[MechaLend] Peminjaman #{$this->borrowing->id} {$label}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Status peminjaman Anda telah diperbarui menjadi **{$label}**.")
            ->line("ID Peminjaman: #{$this->borrowing->id}")
            ->line("Tanggal Pinjam: {$this->borrowing->borrow_date->format('d M Y')}")
            ->line("Tanggal Kembali: {$this->borrowing->return_date->format('d M Y')}")
            ->action('Lihat Detail', route('borrowings.show', $this->borrowing))
            ->line('Terima kasih telah menggunakan MechaLend.');
    }
}
