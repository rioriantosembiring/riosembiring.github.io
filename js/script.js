// memanggil jquerry
$(document).ready(function() {


// event ketika ditulis
$('#key').on('keyup', function(){

    // menggunakan ajax
     $('#container').load('ajax/mahasiswa.php?key=' + $('#key').val());

    // $_Get
    // $.get('ajax/mahasiswa.php?key=' + $('#key').val(), function(data) {
        // $('#container').html(data);

    // });

});


});