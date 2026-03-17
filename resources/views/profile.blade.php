@extends('layouts.main')
@section('title')
	PBB | {{ $check->name }} | {{ $check->position }}
@endsection
@section('myMenu')

@endsection

@section('style')
<style>
.dataTables_wrapper .dataTables_processing {
	background-color:red;
}

.dataTables_wrapper .dataTables_filter label {
    width: 15em;
}

div.dataTables_wrapper div.dataTables_filter {
    width: 95%;
/*    float: right;*/
}

div.dt-datetime {
    width: 100%;
/*    max-width: 24em;*/
}

table.dataTable td {
  padding: 5px 5px;
}

.dataTables_wrapper .dataTables_processing {
	position: absolute;
	top: 30%;
	left: 50%;
	width: 30%;
	height: 40px;
	margin-left: -20%;
	margin-top: -25px;
	padding-top: 20px;
	text-align: center;
	font-size: 1.2em;
	background:none;
}

.btn-group {
	float: left;
}

table.dataTable tbody tr.stripe1 {
    background-color: #E8E8E8;
}
table.dataTable tbody tr.stripe2 {
    background-color: #c0c0c0;
    border-bottom: solid #c0c0c0;
}

.dtsb-search {
	display: none !important;
}

.fixedHeader-floating{
	font-size: 12px;
}

</style>
<style>
	div.dtsb-searchBuilder div.dtsb-group div.dtsb-logicContainer button.dtsb-clearGroup {
    width: 1.6em;
}
</style>
@endsection

@section('content')
<div class="card mb-3">
  <div class="card-header position-relative min-vh-25 mb-7">
    <div class="bg-holder rounded-3 rounded-bottom-0" style="background-image:url({{URL('/assets_admin_v2')}}/img/generic/bg-2.jpg);">
    </div>
    <!--/.bg-holder-->

    <div class="avatar avatar-5xl avatar-profile"><img class="rounded-circle img-thumbnail shadow-sm" src="{{URL('/')}}/upload/noprof.png" width="200" alt="" /></div>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="col-lg-6">
        <h4 class="mb-1"> {{ $check->name }}<span data-bs-toggle="tooltip" data-bs-placement="right" title="Verified"></span>
        </h4>
        <h5 class="fs-0 fw-normal">{{$check->position}} at {{$check->designation}}</h5>
        <p class="text-500">{{$check->department}}</p>
        <button onClick="downloadVCF()" class="btn btn-falcon-success btn-sm px-3" type="button"><i class="fa fa-download"></i> Download VCF</button>
        <div class="border-dashed-bottom my-4 d-lg-none"></div>
      </div>
      <div class="col-lg-3">
        @if($check->old_email != "")
      	<span class="d-flex align-items-center mb-2" href="#">
      		<span class="fas fa-envelope fa-lg fs-3 me-2 text-700" data-fa-transform="grow-2"></span>
          <div class="flex-1">
            <h6 class="mb-0">{{$check->old_email}}</h6>
          </div>
        </span>
        @endif
        @if($check->email != "")
      	<span class="d-flex align-items-center mb-2" href="#">
      		<span class="fas fa-envelope fa-lg fs-3 me-2 text-700" data-fa-transform="grow-2"></span>
          <div class="flex-1">
            <h6 class="mb-0">{{$check->email}}</h6>
          </div>
        </span>
        @endif
      </div>
      <div class="col-lg-3">
        @if($check->contact_number != "")
      	<span class="d-flex align-items-center mb-2" href="#">
      		<span class="fas fa fa-phone fa-lg fs-3 me-2 text-700" data-fa-transform="grow-2"></span>
          <div class="flex-1">
            <h6 class="mb-0">{{$check->contact_number}}</h6>
          </div>
        </span>
        @endif
        @if($check->mobile_number != "")
      	<span class="d-flex align-items-center mb-2" href="#">
      		<span class="fas fa fa-phone fa-lg fs-3 me-2 text-700" data-fa-transform="grow-2"></span>
          <div class="flex-1">
            <h6 class="mb-0">{{$check->mobile_number}}</h6>
          </div>
        </span>
        @endif
      </div>
    </div>
  </div>
</div>

@endsection

@section('page-script')
<script>
function downloadVCF() {
  const vcard =
    "BEGIN:VCARD\r\n" +
    "VERSION:3.0\r\n" +
    "FN:{{ $check->name }}\r\n" +
    @if($check->contact_number != "")
    "TEL;TYPE=WORK,VOICE:{{Pbb::fixNumber($check->contact_number)}}\r\n" +
    @endif
    @if($check->mobile_number != "")
    "TEL;TYPE=WORK,VOICE:{{Pbb::fixNumber($check->mobile_number)}}\r\n" +
    @endif
    @if(!empty($check->old_email))
      "EMAIL;TYPE=WORK:{{ $check->old_email }}\r\n" +
    @endif
    @if(!empty($check->email))
      "EMAIL;TYPE=WORK:{{ $check->email }}\r\n" +
    @endif
    "ORG:{{ $check->department }}\r\n" +
    "TITLE:{{ $check->position }}\r\n" +
    "END:VCARD\r\n";

  const blob = new Blob([vcard], { type: 'text/vcard' });
  const url = URL.createObjectURL(blob);

  const a = document.createElement('a');
  a.href = url;
  a.download = 'contact.vcf';
  a.click();

  URL.revokeObjectURL(url);
}
</script>

@endsection