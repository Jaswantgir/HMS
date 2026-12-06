@extends('layouts.admin')
@section('title', 'Visitor QR Scanner')
@section('content')
<div class="stat-card" style="max-width:640px">
  <h5 class="mb-3">Security Gate Scanner</h5>
  <div class="mb-3"><label class="form-label">QR Token</label><input id="token" class="form-control" placeholder="Scan or paste visitor / attendant QR"></div>
  <div class="mb-3"><label class="form-label">Location</label><input id="location" class="form-control" value="main_gate"></div>
  <div class="d-flex gap-2 mb-3 flex-wrap">
    <button class="btn btn-success" id="btn-entry">Record Entry</button>
    <button class="btn btn-outline-primary" id="btn-exit">Record Exit</button>
    <button class="btn btn-outline-secondary" id="btn-id">Identify</button>
  </div>
  <div id="result" class="alert d-none"></div>
</div>
@endsection
@push('scripts')
<script>
async function scan(action){
  const token=document.getElementById('token').value.trim();
  const location=document.getElementById('location').value.trim();
  const box=document.getElementById('result');
  box.classList.remove('d-none','alert-success','alert-danger');
  const res=await fetch(@json(route('admin.visitors.scan')),{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},body:JSON.stringify({token,action,location})});
  const data=await res.json();
  box.classList.add(data.success?'alert-success':'alert-danger');
  let extra='';
  if(data.data){extra=` — ${data.data.visitor_name||data.data.patient||''} (${data.type})`;}
  box.textContent=(data.message||'Done')+extra;
}
document.getElementById('btn-entry').onclick=()=>scan('entry');
document.getElementById('btn-exit').onclick=()=>scan('exit');
document.getElementById('btn-id').onclick=()=>scan('identify');
</script>
@endpush
