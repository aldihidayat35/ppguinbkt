<!DOCTYPE html>
<html>
<head>
    <title>Test CRUD Wilayah</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h1>Test CRUD Wilayah</h1>
    
    <h3>Test CREATE (POST)</h3>
    <button onclick="testCreate()">Test Create</button>
    <div id="create_result"></div>
    
    <h3>Test READ (GET)</h3>
    <button onclick="testRead()">Test Read</button>
    <div id="read_result"></div>
    
    <h3>Test UPDATE (POST)</h3>
    <button onclick="testUpdate()">Test Update</button>
    <div id="update_result"></div>
    
    <h3>Test DELETE (POST)</h3>
    <button onclick="testDelete()">Test Delete</button>
    <div id="delete_result"></div>

    <script>
        const baseUrl = '<?= site_url() ?>';
        
        function testCreate() {
            $.ajax({
                url: baseUrl + '/admin/wilayah/create',
                type: 'POST',
                data: {
                    provinsi: 'Test Provinsi',
                    kabupaten: 'Test Kabupaten', 
                    kecamatan: 'Test Kecamatan',
                    id_kecamatan: 'TEST001'
                },
                dataType: 'json',
                success: function(result) {
                    $('#create_result').html('<pre>' + JSON.stringify(result, null, 2) + '</pre>');
                },
                error: function(xhr, status, error) {
                    $('#create_result').html('<p style="color:red">Error: ' + error + '</p><pre>' + xhr.responseText + '</pre>');
                }
            });
        }
        
        function testRead() {
            $.ajax({
                url: baseUrl + '/admin/wilayah/get_by_id/1',
                type: 'GET',
                dataType: 'json',
                success: function(result) {
                    $('#read_result').html('<pre>' + JSON.stringify(result, null, 2) + '</pre>');
                },
                error: function(xhr, status, error) {
                    $('#read_result').html('<p style="color:red">Error: ' + error + '</p><pre>' + xhr.responseText + '</pre>');
                }
            });
        }
        
        function testUpdate() {
            $.ajax({
                url: baseUrl + '/admin/wilayah/update',
                type: 'POST',
                data: {
                    id: 1,
                    provinsi: 'Updated Provinsi',
                    kabupaten: 'Updated Kabupaten',
                    kecamatan: 'Updated Kecamatan', 
                    id_kecamatan: 'UPD001'
                },
                dataType: 'json',
                success: function(result) {
                    $('#update_result').html('<pre>' + JSON.stringify(result, null, 2) + '</pre>');
                },
                error: function(xhr, status, error) {
                    $('#update_result').html('<p style="color:red">Error: ' + error + '</p><pre>' + xhr.responseText + '</pre>');
                }
            });
        }
        
        function testDelete() {
            $.ajax({
                url: baseUrl + '/admin/wilayah/delete',
                type: 'POST',
                data: {
                    id: 1
                },
                dataType: 'json',
                success: function(result) {
                    $('#delete_result').html('<pre>' + JSON.stringify(result, null, 2) + '</pre>');
                },
                error: function(xhr, status, error) {
                    $('#delete_result').html('<p style="color:red">Error: ' + error + '</p><pre>' + xhr.responseText + '</pre>');
                }
            });
        }
    </script>
</body>
</html>
