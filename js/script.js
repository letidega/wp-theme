jQuery(document).ready(function($) {
    // Escuchamos el clic en el botón del menú
    $('.menu-toggle').on('click', function(e) {
        e.preventDefault(); // Evitamos el comportamiento por defecto del botón
        
        // Desplegamos o contraemos la lista del menú
        $('.menu-principal ul').slideToggle(300);
        
        // Le añadimos una clase al botón por si queremos cambiar su estilo (ej. cambiar el icono a una 'X')
        $(this).toggleClass('menu-abierto');
    });

    // Pequeño truco para evitar bugs si el usuario redimensiona la ventana en PC
    $(window).resize(function() {
        if ($(window).width() > 768) {
            $('.menu-principal ul').removeAttr('style');
        }
    });
});