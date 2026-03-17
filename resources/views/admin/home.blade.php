@extends('layouts.main')
@section('title')
	QR Generator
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
    <div class="card-header">
      <div class="row flex-between-end">
        <nav aria-label="breadcrumb">
		  <ol class="breadcrumb">
		    <li class="breadcrumb-item"><a href="{{URL('/')}}"><i class="fas fa-home"></i></a></li>
		    <li class="breadcrumb-item active" aria-current="page">Phonebook</li>
		  </ol>
		</nav>
      </div>
    </div>
    <div class="card-body bg-light">
      <div class="tab-content">
				<div class="form-body" style="font-size: 12px;">
					<form id="myForm" action="{{URL('/')}}/printQr" method="POST" target="_blank">
			    @csrf
			    	<input type="hidden" name="selected" id="selected_check">
						<table style="width:100%" class="table table-bordered table-striped mb-none" id="table_id">
							<thead>
					        <tr>
	                  <th style="vertical-align: middle; width: 10px;"><input type="checkbox" name="select_all" value="1" id="example-select-all"></th>
	                  <th>Name</th>
	                  <th>Position</th>
	                  <th>Group</th>
	                  <th>Department</th>
	                  <th>Contact Number</th>
	                  <th>Old Email Address</th>
	                  <th>New Email Address</th>
	                  <th>Designation</th>
	                </tr>
					    </thead>
							<tbody>
							</tbody>
						</table>
					</form>
				</div>
    	</div>
    </div>
</div>

@endsection

@section('page-script')
<script>

	let selectedRows = [];

	var table = $('#table_id').DataTable({
	    stateSave: true,
	    // processing: true,
	    // serverSide: true,  
	    dom: 'QBfrtpi',
	    order: [[1, 'asc']],
	    scrollX: true,
	    'columnDefs': [{
	        'targets': 0,
	        'searchable': false,
	        'orderable': false,
	        'className': 'dt-body-center',
	        'render': function (data, type, full, meta) {
	            // Only render checkbox if column 7 has data
	            if (full[7]) {
	                return '<input type="checkbox" class="row-checkbox" value="' + $('<div/>').text(data).html() + '">';
	            } else {
	                return '';
	            }
	        }
	    }],
	    searchBuilder: {
	        columns: [1,2,3,4,5,6,7,8],
	        depthLimit: 2,
	        preDefined: {
	            criteria: []
	        }
	    },
	    "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
	    buttons: [
	        {
				    text: '<i class="fa fa-qrcode"></i> Print QR Code',
				    name: 'submitSelected', // 🔥 this is required to use :name selector
				    className: 'btn-primary',
				    action: function (e, dt, node, config) {
				      if ($('#selected_check').val()) {
				        $('#myForm').submit();
				      }
				    },
				    enabled: false // 🔒 start as disabled
				  },
	        {
	            extend: 'pageLength',
	            className: 'datatable_button',
	        },
	        {
	            extend: 'excel',
	            className: 'datatable_button',
	            text: 'Export',
	            title: 'Phonebook as of {{date('M d, Y')}}',
	            exportOptions: {}
	        },
	        {
	            extend: 'colvis',
	            className: 'datatable_button'
	        },
	        {
	            text: 'Refresh',
	            className: 'datatable_button',
	            action: function (e, dt, node, config) {
	                dt.ajax.reload();
	            }
	        }
	    ],
	    language: {
	        "processing": "Loading. Please wait...",
	    },
	    responsive: true,
	    "ajax": {
	        url: "{{URL('/')}}/fetchPhonebook",
	        "type": "POST",
	        "data": {
	            "_token": "{{ csrf_token() }}",
	        }
	    },
	    preDrawCallback: function(settings) {
	        if ($.fn.DataTable.isDataTable('#table_id')) {
	            var dt = $('#table_id').DataTable();
	            var settings = dt.settings();
	            if (settings[0].jqXHR) {
	                settings[0].jqXHR.abort();
	            }
	        }
	    },
	    drawCallback: function (settings) {
	        $('#example-select-all').prop("checked", false).prop("indeterminate", false);
	        updateSelectedInput(); // update selection on redraw
	    },
	    initComplete: function () {
		    // Remove btn-secondary from all buttons
		    $('.dt-button').removeClass('btn-secondary');
		  }
	});

	// ✅ Place AFTER the `table` definition
	function updateSelectedInput() {

		if(table){
			$('#selected_check').val(selectedRows.join(','));

	    table.button('submitSelected:name')[selectedRows.length ? 'enable' : 'disable']();

	    const checkboxes = $('#table_id tbody input.row-checkbox');
	    const checked = checkboxes.filter(':checked');

	    $('#example-select-all')
	      .prop('checked', checkboxes.length === checked.length && checked.length > 0)
	      .prop('indeterminate', checked.length > 0 && checked.length < checkboxes.length);
		}

	}

	// ✅ Select All checkbox logic
	$('#example-select-all').on('click', function () {
  	const isChecked = this.checked;

	  // Loop through ALL rows (not just visible)
	  table.rows().every(function () {
	    const node = this.node();
	    const input = $('input.row-checkbox', node);
	    const value = input.val();

	    if (isChecked) {
	      input.prop('checked', true);
	      if (value && !selectedRows.includes(value)) {
	        selectedRows.push(value);
	      }
	    } else {
	      input.prop('checked', false);
	      selectedRows = selectedRows.filter(v => v !== value);
	    }
	  });

	  updateSelectedInput();
	});

	// ✅ Listen to individual checkbox changes
	// ✅ Handle individual checkboxes
  $('#table_id tbody').on('change', 'input.row-checkbox', function () {
    const value = $(this).val();
    if (this.checked) {
      if (!selectedRows.includes(value)) selectedRows.push(value);
    } else {
      selectedRows = selectedRows.filter(v => v !== value);
    }
    updateSelectedInput();
  });

	$('#example-select-all').on('change', updateSelectedInput); // for edge case
	$('.dt-button.datatable_button').removeClass('btn btn-secondary');


</script>
@endsection