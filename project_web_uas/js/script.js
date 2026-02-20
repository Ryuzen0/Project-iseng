// Jquery tolong ambilkan saya document, 
//lalu ketika document itu siap maka jalankan fungsi berikut.

// $(document).ready(function() {
//     // Event when keyword is typed
//     $('#keyword').on('input', () => {
//       const keyword = $('#keyword').val();
//       $('#container').load(`ajax/product-ajax.php?keyword=${keyword}`);
      
//     });
//   });
// Script dibawah ini adalah Menggunakan Jquery
var keyword = document.getElementById("keyword"); // Javascript tolong carikan saya id keyword yang ada di document
var tombolcari = document.getElementById("cari");
var container = document.getElementById("container");

// Tambahkan event ketika keyword ditulis
keyword.addEventListener('keypress',function(){

      // Buat object Ajax
      var xhr = new XMLHttpRequest();

      // Cek kesiapan Ajaxnya
      xhr.onreadystatechange = function(){
        if(xhr.readyState == 4 && xhr.status == 200 ){
            container.innerHTML = xhr.responseText;
        }
      }

      // Eksekusi Ajax
      xhr.open('GET', 'ajax/product-ajax.php?keyword= ' + keyword.value, true);

      xhr.send();
       
});