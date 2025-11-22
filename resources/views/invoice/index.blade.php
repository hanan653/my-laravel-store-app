hellow in index 

<a href={{ route ('invoices.create') }}> create new  </a>
<div>



@foreach ($invoices as $invoice)

{{ $invoice }}
<ul>
    <li>
        customer_name : {{ $invoice->customer_name }}
    </li>
    <li>
        inserting date :{{ $invoice->date }}
    </li>
    <li>
        total:  {{ $invoice->total_amount }}
    </li>
</ul>

    
@endforeach

</div>