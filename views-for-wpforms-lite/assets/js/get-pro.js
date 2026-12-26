( function () {
	const page = document.querySelector( '.wpfv-pro' );
	if ( ! page ) {
		return;
	}

	// Goals.
	const tabs = Array.from( page.querySelectorAll( '[role="tab"]' ) );
	const select = ( tab ) => {
		tabs.forEach( ( item ) => {
			const active = item === tab;
			item.setAttribute( 'aria-selected', active );
			item.tabIndex = active ? 0 : -1;
			document.getElementById( item.getAttribute( 'aria-controls' ) ).hidden = ! active;
		} );
	};
	tabs.forEach( ( tab, index ) => {
		tab.addEventListener( 'click', () => select( tab ) );
		tab.addEventListener( 'keydown', ( event ) => {
			const targets = {
				ArrowDown: index + 1,
				ArrowRight: index + 1,
				ArrowUp: index - 1,
				ArrowLeft: index - 1,
				Home: 0,
				End: tabs.length - 1,
			};
			if ( event.key in targets ) {
				event.preventDefault();
				const next = tabs[ ( targets[ event.key ] + tabs.length ) % tabs.length ];
				select( next );
				next.focus();
			}
		} );
	} );

	// Plan finder.
	const finder = page.querySelector( '.wpfv-pro-finder' );
	const message = finder.querySelector( '.wpfv-pro-result p' );
	const buttons = Array.from( finder.querySelectorAll( '.wpfv-pro-result a' ) );
	finder.addEventListener( 'change', () => {
		const levels = Array.from( finder.querySelectorAll( 'input:checked' ), ( input ) => Number( input.value ) );
		const plan = levels.length ? Math.max( ...levels ) : 0;

		buttons.forEach( ( button ) => {
			// Offer the largest plan until something is ticked.
			button.hidden = Number( button.dataset.plan ) !== ( plan || buttons.length );
		} );
		finder.querySelectorAll( 'th[data-plan], td[data-plan]' ).forEach( ( cell ) => {
			cell.classList.toggle( 'is-match', Number( cell.dataset.plan ) === plan );
		} );
		message.textContent = plan
			? message.dataset.result.replace( '%s', buttons.find( ( button ) => ! button.hidden ).dataset.name )
			: message.dataset.empty;
	} );
}() );
