@extends('layouts.admin')
@section('title', 'QR Check-In')
@section('content')
<div class="stat-card" style="max-width:640px">
  <h5 class="mb-3">Scan Appointment / Patient / Visitor QR</h5>
  <div class="mb-3"><label class="form-label">Token</label><input id="token" class="form-control" placeholder="Paste opaque QR token"></div>
  <div class="d-flex gap-2 mb-3 flex-wrap">
    <button class="btn btn-success" id="btn-in">Check In / Entry</button>
    <button class="btn btn-outline-primary" id="btn-out">Check Out / Exit</button>
    <button class="btn btn-outline-secondary" id="btn-id">Identify</button>
  </div>
  <div id="result" class="alert d-none"></div>
</div>
@endsection
@push('scripts')
<script>
async function scan(action){
  const token=document.getElementById('token').value.trim();
  const box=document.getElementById('result');
  box.classList.remove('d-none','alert-success','alert-danger');
  const res=await fetch(@json(route('admin.qr.process')),{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},body:JSON.stringify({token,action})});
  const data=await res.json();
  box.classList.add(data.success?'alert-success':'alert-danger');
  let extra='';
  if(data.appointment){extra=` — ${data.appointment.patient} (${data.appointment.number})`;}
  else if(data.data){extra=` — ${data.data.patient||data.data.visitor_name||''} [${data.type||''}]`;}
  box.textContent=(data.message||'')+extra;
}
document.getElementById('btn-in').onclick=()=>scan('check_in');
document.getElementById('btn-out').onclick=()=>scan('check_out');
document.getElementById('btn-id').onclick=()=>scan('identify');
</script>
@endpush
