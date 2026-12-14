<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TransaksiSelesai extends Notification
{
    use Queueable;

    public $transaction;
    // Terima data transaksi dari model
    public function __construct($transaction)
    {
        $this->transaction = $transaction;
    }

    // Kita simpan notifnya di database
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // Format pesan yang bakal disimpen
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => '🎉 Saldo Masuk!',
            'message' => 'Hore! Saldo Rp ' . number_format($this->transaction->total_value, 0, ',', '.') . ' berhasil ditambahkan dari setoran sampahmu (Kode: ' . $this->transaction->transaction_code . ').',
            'amount' => $this->transaction->total_value
        ];
    }
}
