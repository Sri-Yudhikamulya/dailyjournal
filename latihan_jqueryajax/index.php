<body>
    <h1>JQuery AJAX</h1>
    <div>
      <input type="text" id="search"/>
      <button id="tombol">Ambil</button><hr/>
      <div id="hasil"></div>
    </div>    

    <script>
      $("#tombol").on("click", function() {
        let keyword = $("#search").val();

        $.ajax({
          url: "part.php",
          type: "POST",
          data: {
              keyword: keyword
          },
          success: function (data) {
            $("#hasil").html(data);
          },
        });
      });
    </script>
  </body>
