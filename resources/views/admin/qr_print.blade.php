<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QR Code Generator - 10 per Row</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/qr-code-styling@1.5.0/lib/qr-code-styling.js"></script>

  <style>
  html, body {
    margin: 0;
    padding: 0;
  }

  .qr-block {
    width: 10%;
    padding: 6px;
    box-sizing: border-box;
    text-align: center;
    display: inline-block;
    vertical-align: top;
  }

  .qr-inner {
/*    border: 1px dashed #ccc;
    height: 160px;*/
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .qr-inner svg {
    max-width: 100%;
    max-height: 90px;
    margin: 0 auto 5px;
  }

  .qr-text {
    font-size: 9px;
    word-break: break-word;
  }

  #printable {
    margin: 0;
    padding: 0;
    width: 100%;
    display: block;
  }

  @media print {
    @page {
      /*size: A4 landscape;*/
      /*margin: 0;*/
    }

    html, body {
      width: 100%;
      height: 100%;
      margin: 0;
      padding: 0;
    }

    body * {
      visibility: hidden;
    }

    #printable, #printable * {
      visibility: visible;
    }

    #printable {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
    }

    .qr-block {
      float: left;
      width: 10%;
      page-break-inside: avoid;
    }

    .clear {
      clear: both;
    }
  }
</style>
</head>
<body>

  <div id="printable">
  	@foreach($query as $result)
  	<div class="qr-block">
  		<div class="qr-inner">
  			<?php
  				$data = URL('/').'/view/'.$result->email;

  			?>
     		{!! 
     			QrCode::size(150)
				    ->color(3, 103, 103)
				    ->backgroundColor(255,255,255)
				    ->generate($data) 
			!!}
          <div class="qr-text">{{$result->email}}</div>
        </div>
    </div>
    @endforeach
  </div>

  <script>
    const jsonData = {!! json_encode($query) !!};

    function processJSON() {
      const printable = document.getElementById('printable');
      // printable.innerHTML = "";

      let rendered = 0;

      jsonData.forEach((item, index) => {
        // const qrData = `{{URL('/view/')}}${item.email}`;
        // const qrId = `qr-${index}`;

        // const wrapper = document.createElement('div');
        // wrapper.className = 'qr-block';

        // const content = document.createElement('div');
        // content.className = 'qr-inner';
        // content.innerHTML = `
        //   <div id="${qrId}"></div>
        //   <div class="qr-text">${item.email}</div>
        // `;

        // wrapper.appendChild(content);
        // printable.appendChild(wrapper);

        // Clear float after every 10 QR blocks
        // if ((index + 1) % 10 === 0) {
        //   const clearDiv = document.createElement('div');
        //   clearDiv.className = 'clear';
        //   printable.appendChild(clearDiv);
        // }

        // const qr = new QRCodeStyling({
        //   width: 80,
        //   height: 80,
        //   type: "svg",
        //   data: qrData,
        //   image: "{{ url('/upload/pbb_icon.png') }}", // replace with actual logo URL
        //   dotsOptions: {
        //     color: "#036767",
        //     type: "classy"
        //   },
        //   cornersSquareOptions: { type: "dot" },
        //   cornersDotOptions: { type: "dot" },
        //   imageOptions: {
        //     crossOrigin: "anonymous",
        //     margin: 3
        //   }
        // });

        // qr.append(document.getElementById(qrId));

        setTimeout(() => {
		  rendered++;
		  if (rendered === jsonData.length) {
		    setTimeout(() => {
		      window.print();

		      // Close the tab after print dialog is closed
		      window.close();
		    }, 800); // Adjust this delay if needed
		  }
		}, 100);
      });
    }
  </script>
  <script>
  window.onload = function () {
    // Call your function here
    processJSON();
  };
</script>
</body>
</html>
