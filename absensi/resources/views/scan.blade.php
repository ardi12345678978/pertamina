<!DOCTYPE html>
<html>
<head>
    <title>Scan QR</title>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body>
    <h1>Scan QR untuk Absen</h1>
    <div id="reader" style="width:300px;"></div>

    <script>
        function onScanSuccess(decodedText) {
            // kirim token ke server untuk absensi
            fetch("{{ route('scan.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ token: decodedText })
            })
            .then(res => res.json())
            .then(data => alert(data.message))
            .catch(err => alert("Error: " + err));
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>
</html>
