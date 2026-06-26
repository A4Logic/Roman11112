<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderCompleted extends Mailable
{
    use Queueable, SerializesModels;
    public $order;
    public $codes;
    public $attachments;

    public function __construct($order, $codes = [], $attachments = [])
    {
        $this->order = $order;
        $this->codes = $codes;
        $this->attachments = $attachments;
    }

    public function build()
    {
        $m = $this->subject("Your order {$this->order->order_number}")->view('emails.order_completed')->with([
            'order' => $this->order,
            'codes' => $this->codes
        ]);
        foreach($this->attachments as $p) if(file_exists($p)) $m->attach($p);
        return $m;
    }
}
