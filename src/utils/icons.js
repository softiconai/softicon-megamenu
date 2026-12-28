import { icon } from '../vendor/softicon-tools/components/icons';
// the menu item icons, line drawings made for this plugin; render.php prints them from the same file (block::label())
import itemPaths from '../../includes/icons.json';

// a menu bar with a panel of links under it
export const blockIcon = icon('M3 4h18v3H3zm0 5h18v11H3zm1.5 1.5v8h15v-8zM6 12h4v1.4H6zm0 2.8h4v1.4H6zm7-2.8h4v1.4h-4zm0 2.8h4v1.4h-4z', true);

// a frame (the screen) with the panel inside
const screen = inner => icon('M3 4h18v16H3zm1.5 1.5v13h15v-13z' + inner, true);

export const icons = {
	panel: icon('M4 4h16v3H4zm0 5h16v11H4zm1.5 1.5v8h13v-8z', true),

	hover: icon('M7 3.5l11 8.2-5 .9 2.9 6.2-2.2 1-2.9-6.2L7 17.3z'),
	click: icon('M12 4a8 8 0 1 1 0 16 8 8 0 0 1 0-16m0 1.6a6.4 6.4 0 1 0 0 12.8 6.4 6.4 0 0 0 0-12.8M12 9a3 3 0 1 1 0 6 3 3 0 0 1 0-6', true),

	// how the panel opens
	none: icon('M12 4a8 8 0 1 1 0 16 8 8 0 0 1 0-16m0 1.6a6.4 6.4 0 1 0 0 12.8 6.4 6.4 0 0 0 0-12.8M7.27 15.67l8.4-8.4 1.06 1.06-8.4 8.4z', true),
	fade: icon('M3 6h7v12H3zm9 0h4.5v12H12zm6.5 0h2v12h-2z'),
	fadeUp: icon('M4 13h16v7H4zm8-10l4.5 4.5-1.1 1.1-2.6-2.6V11h-1.6V6L8.6 8.6 7.5 7.5z'),
	slideDown: icon('M4 3h16v3H4zm7.2 5h1.6v5l2.6-2.6 1.1 1.1L12 16l-4.5-4.5 1.1-1.1 2.6 2.6zM4 18h16v2H4z'),

	accordion: icon('M4 5h16v1.6H4zm0 4h16v1.6H4zm4 4h12v1.6H8zm0 4h12v1.6H8z'),
	link: icon('M4 11.2h12.2l-4-4 1.1-1.1 5.9 5.9-5.9 5.9-1.1-1.1 4-4H4z'),

	content: screen('M9 7.5h6v9H9z'),
	wide: screen('M6.5 7.5h11v9h-11z'),
	full: screen('M4.5 7.5h15v9h-15z'),
	custom: icon('M4 6.2h9v1.6H4zm12 0h4v1.6h-4zM14 4.5h1.6v5H14zM4 16.2h4v1.6H4zm7 0h9v1.6h-9zM9 14.5h1.6v5H9z'),

	// the menu item on top, the panel under it
	center: icon('M9.5 3.5h5v3h-5zM4 8.5h16v12H4zm1.5 1.5v9h13v-9z', true),
	left: icon('M4 3.5h5v3H4zm0 5h12v12H4zm1.5 1.5v9h9v-9z', true),
	right: icon('M15 3.5h5v3h-5zM8 8.5h12v12H8zm1.5 1.5v9h9v-9z', true),

	// the icon before or after the text
	before: icon('M3 9h6v6H3zm8 2h10v2H11z'),
	after: icon('M3 11h10v2H3zm12-2h6v6h-6z')
};

// a menu item's icon by its key, the same markup as render.php; null for no icon or an unknown key
export const itemIcon = key => (itemPaths[key] ? <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' strokeWidth='2' strokeLinecap='round' strokeLinejoin='round' aria-hidden='true' focusable='false'>
	<path d={itemPaths[key]} />
</svg> : null);
