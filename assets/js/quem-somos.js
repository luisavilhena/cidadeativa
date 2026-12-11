/**
 * Quem somos: efeito "preso" do semicírculo amarelo (estilos em quem-somos.css).
 *
 * Quando o semicírculo inteiro aparece (base na base da tela), a seção fica
 * presa (sticky) e o amarelo se expande até cobrir a tela toda, sem sobrar
 * o fundo neutro. Só então a página volta a descer. O trecho preso é curto
 * (--qs-pin, 45% da altura da tela). Rolando para cima, o efeito se desfaz
 * e volta ao semicírculo. Com "reduzir movimento", fica o semicírculo, sem efeito.
 */
( function () {
	'use strict';

	var pin = document.querySelector( '.c-quem-somos__pin' );
	var intro = pin && pin.querySelector( '.c-quem-somos__intro' );
	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	if ( ! intro || reduceMotion ) {
		return;
	}

	var ticking = false;
	var stickTop = 0;

	// Onde o semicírculo fica preso: com a base dele na base da tela.
	function measure() {
		stickTop = Math.round( window.innerHeight - intro.offsetHeight );
		pin.style.setProperty( '--qs-top', stickTop + 'px' );
	}

	function update() {
		ticking = false;

		var travel = pin.offsetHeight - intro.offsetHeight; // trecho preso, em px
		var scrolled = stickTop - pin.getBoundingClientRect().top;
		var fill = travel > 0 ? Math.min( 1, Math.max( 0, scrolled / travel ) ) : 1;

		pin.style.setProperty( '--qs-fill', fill.toFixed( 3 ) );
	}

	function request() {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( update );
		}
	}

	pin.classList.add( 'is-animated' );
	measure();
	update();

	window.addEventListener( 'scroll', request, { passive: true } );
	window.addEventListener( 'resize', function () {
		measure();
		request();
	} );
}() );
