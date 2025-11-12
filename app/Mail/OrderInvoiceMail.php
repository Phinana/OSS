<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Order yang akan dikirimkan ke view.
     *
     * @var \App\Models\Order
     */
    public $order;

    /**
     * File PDF invoice dalam bentuk binary.
     *
     * @var string
     */
    public $pdf;

    /**
     * Buat instance baru untuk email invoice.
     *
     * @param  \App\Models\Order  $order
     * @param  string  $pdfBinary
     * @return void
     */
    public function __construct(Order $order, string $pdfBinary)
    {
        $this->order = $order;
        $this->pdf = $pdfBinary;
    }

    /**
     * Bangun isi email dengan subject, markdown, dan lampiran PDF.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(
            config('mail.from.address', 'no-reply@ossstore.com'),
            config('mail.from.name', 'OSS Kesehatan')
        )
            ->subject('Invoice Pesanan #' . $this->order->id)
            ->markdown('emails.invoice', [
                'order' => $this->order,
            ])
            ->attachData(
                $this->pdf,
                "invoice-{$this->order->id}.pdf",
                ['mime' => 'application/pdf']
            );
    }
}
