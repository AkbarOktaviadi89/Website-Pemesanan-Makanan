<script>
  $(function () {
    $.ajaxSetup({
      headers: {
        'Accept': 'application/json'
      }
    });

    function getData() {
      $.get("{{ url('app/table-number/read') }}", {}, function (data) {
        $('#dataTableNumber').html(data); // ini memang HTML (blade partial)
      });
    }

    getData();

    $('#form').on('submit', function (event) {
      event.preventDefault();
      var formData = new FormData(this);

      $.ajax({
        type: 'POST',
        url: '{{ route('app.table_number.store') }}',
        data: formData,
        contentType: false,
        processData: false,
        dataType: 'json', // bantu jQuery tahu ini JSON
        success: function (response) {
          $('#createTableModal').modal('hide');
          getData();
          $('#form')[0].reset();
        },
        error: function (xhr) {
          console.error('Status:', xhr.status);
          console.error('Response:', xhr.responseText);
          // contoh handling 422 (validasi)
          if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            // tampilkan pesan validasi sesuai kebutuhan
            console.log(xhr.responseJSON.errors);
          }
        }
      });
    });
  });
</script>
