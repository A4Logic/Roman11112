<p>Thank you — your order number is <strong>{{ $order->order_number }}</strong>.</p>

@if(!empty($codes))
<p>Your package code(s):</p>
<ul>
@foreach($codes as $c)
  <li>{{ $c }}</li>
@endforeach
</ul>
@endif

<p>We sent the files attached. If you didn't receive them, <a href="mailto:yasir@a4logic.com?subject=I would like to report an issue with the following ordernumber: {{ $order->order_number }}">click here to report</a>.</p>
