@extends('layouts.app')

@section('content')
<div class="container">
  <h1>Create Invoice</h1>

  <form id="invoiceForm" action="{{ route('invoices.store') }}" method="POST">
    @csrf
    <div>
      <label>Customer</label>
      <input name="customer_name" required>
    </div>
    <div>
      <label>Date</label>
      <input name="date" type="date" required value="{{ date('Y-m-d') }}">
    </div>

    <h3>Items</h3>
    <table id="itemsTable" border="1" cellpadding="6">
      <thead>
        <tr>
          <th>Description</th>
          <th>Quantity</th>
          <th>Unit Price</th>
          <th>Line Total</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="itemsBody">
        <!-- rows will be here -->
      </tbody>
    </table>

    <button type="button" id="addRowBtn">Add Row</button>

    <div style="margin-top:12px;">
      <strong>Total: </strong><span id="totalDisplay">0.00</span>
    </div>

    <!-- Hidden inputs for submission -->
    <div id="hiddenItems"></div>

    <div style="margin-top:12px;">
      <button type="submit">Save Invoice</button>
    </div>
  </form>
</div>

<script>
(function(){
  let items = []; // local representation of rows

  const itemsBody = document.getElementById('itemsBody');
  const hiddenItems = document.getElementById('hiddenItems');
  const totalDisplay = document.getElementById('totalDisplay');
  const addRowBtn = document.getElementById('addRowBtn');

  function render() {
    itemsBody.innerHTML = '';
    hiddenItems.innerHTML = '';
    let total = 0;
    items.forEach((it, idx) => {
      const lineTotal = (Number(it.quantity) * Number(it.unit_price)).toFixed(2);
      total += parseFloat(lineTotal);

      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><input data-idx="${idx}" class="desc" value="${escapeHtml(it.description)}"></td>
        <td><input data-idx="${idx}" class="qty" type="number" min="1" value="${it.quantity}"></td>
        <td><input data-idx="${idx}" class="price" type="number" step="0.01" min="0" value="${it.unit_price}"></td>
        <td class="lt">${lineTotal}</td>
        <td><button type="button" class="remove" data-idx="${idx}">Remove</button></td>
      `;
      itemsBody.appendChild(tr);

      // hidden fields to submit whole invoice
      const input = document.createElement('div');
      input.innerHTML = `
        <input type="hidden" name="items[${idx}][description]" value="${escapeHtml(it.description)}">
        <input type="hidden" name="items[${idx}][quantity]" value="${it.quantity}">
        <input type="hidden" name="items[${idx}][unit_price]" value="${it.unit_price}">
      `;
      hiddenItems.appendChild(input);
    });

    totalDisplay.textContent = total.toFixed(2);

    // attach listeners
    document.querySelectorAll('.remove').forEach(btn => {
      btn.addEventListener('click', e => {
        const i = Number(e.currentTarget.dataset.idx);
        items.splice(i,1);
        render();
      });
    });

    document.querySelectorAll('.qty, .price, .desc').forEach(el => {
      el.addEventListener('input', e => {
        const idx = Number(e.currentTarget.dataset.idx);
        if (e.currentTarget.classList.contains('qty')) {
          items[idx].quantity = Math.max(1, Number(e.currentTarget.value) || 1);
        } else if (e.currentTarget.classList.contains('price')) {
          items[idx].unit_price = Number(e.currentTarget.value) || 0;
        } else {
          items[idx].description = e.currentTarget.value;
        }
        render();
      });
    });
  }

  addRowBtn.addEventListener('click', () => {
    items.push({description:'', quantity:1, unit_price:0});
    render();
  });

  // helper escape
  function escapeHtml(text) {
    return String(text || '').replace(/[&<>"']/g, function(m){ return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m];});
  }

  // initial one row
  addRowBtn.click();

})();
</script>
@endsection
