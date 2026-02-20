// Ini untuk Intronya
document.getElementById("skip-button").addEventListener("click", function () {
  var introScreen = document.getElementById("intro-screen");

  // Tambahkan kelas 'fade-out' untuk memulai animasi
  introScreen.classList.add("fade-out");

  // Setelah animasi selesai (1 detik), sembunyikan layar intro dan tampilkan konten utama
  setTimeout(function () {
    introScreen.style.display = "none";
    document.getElementById("main-content").style.display = "block";
  }, 2000); // Waktu ini harus sama dengan durasi transition di CSS
});

// // Load the video file
// const video = document.getElementsByClassName('background-blur');
// video.src = 'img/glx.mp4';
// video.loop = true;
// video.play();

// // Create a video texture
// const videoTexture = new THREE.VideoTexture(video);

// // Create a plane geometry
// const planeGeometry = new THREE.PlaneGeometry(100, 100);

// // Create a material with the video texture
// const material = new THREE.MeshBasicMaterial({ map: videoTexture });

// // Create a mesh with the plane geometry and material
// const mesh = new THREE.Mesh(planeGeometry, material);

// // Add the mesh to the scene
// scene.add(mesh);

// <!-- Typed.js -->

    // <!-- Setup and start animation! -->
  var typing = new Typed('.typing1', {
    strings: ["This is a website that explains the beauty of the moon and also its history."],
    typeSpeed: 30,
    backSpeed: 10,
    showCursor: false,
    // backDelay: 2000,
  });
  // <!-- Akhir Typed Js -->

  // Parallax
// $(window).scroll(function () {
//   var wScroll = $(this).scrollTop();

//   $('#main .con .judul').css({
//     'transform' : 'translate(0px, '+ wScroll +'%)'
//   })
// });
