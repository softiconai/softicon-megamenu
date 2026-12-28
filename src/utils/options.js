import { __ } from '@wordpress/i18n';
import { icons } from './icons';
import { icons as shared } from '../vendor/softicon-tools/components/icons';

export const tabs = [
	{ name: 'general', title: __('General', 'softicon-mega-menu'), className: 'general' },
	{ name: 'style', title: __('Style', 'softicon-mega-menu'), className: 'style' }
];

export const openOptions = [
	{ label: __('Hover', 'softicon-mega-menu'), value: 'hover', icon: icons.hover },
	{ label: __('Click', 'softicon-mega-menu'), value: 'click', icon: icons.click }
];

export const animationOptions = [
	{ label: __('None', 'softicon-mega-menu'), value: 'none', icon: icons.none },
	{ label: __('Fade', 'softicon-mega-menu'), value: 'fade', icon: icons.fade },
	{ label: __('Fade up', 'softicon-mega-menu'), value: 'fade-up', icon: icons.fadeUp },
	{ label: __('Slide down', 'softicon-mega-menu'), value: 'slide-down', icon: icons.slideDown }
];

export const mobileOptions = [
	{ label: __('Show panel', 'softicon-mega-menu'), value: 'accordion', icon: icons.accordion },
	{ label: __('Go to link', 'softicon-mega-menu'), value: 'link', icon: icons.link }
];

export const iconPositionOptions = [
	{ label: __('Before', 'softicon-mega-menu'), value: 'before', icon: icons.before },
	{ label: __('After', 'softicon-mega-menu'), value: 'after', icon: icons.after }
];

// the icons a menu item can show, in this order; their drawings are in includes/icons.json
export const itemIconOptions = [
	{ value: 'home', label: __('Home', 'softicon-mega-menu') },
	{ value: 'shop', label: __('Shop', 'softicon-mega-menu') },
	{ value: 'cart', label: __('Cart', 'softicon-mega-menu') },
	{ value: 'tag', label: __('Tag', 'softicon-mega-menu') },
	{ value: 'sale', label: __('Sale', 'softicon-mega-menu') },
	{ value: 'gift', label: __('Gift', 'softicon-mega-menu') },
	{ value: 'shipping', label: __('Shipping', 'softicon-mega-menu') },
	{ value: 'star', label: __('Star', 'softicon-mega-menu') },
	{ value: 'heart', label: __('Heart', 'softicon-mega-menu') },
	{ value: 'bolt', label: __('Bolt', 'softicon-mega-menu') },
	{ value: 'sparkle', label: __('Sparkle', 'softicon-mega-menu') },
	{ value: 'user', label: __('User', 'softicon-mega-menu') },
	{ value: 'users', label: __('Team', 'softicon-mega-menu') },
	{ value: 'mail', label: __('Email', 'softicon-mega-menu') },
	{ value: 'phone', label: __('Phone', 'softicon-mega-menu') },
	{ value: 'chat', label: __('Chat', 'softicon-mega-menu') },
	{ value: 'bell', label: __('Bell', 'softicon-mega-menu') },
	{ value: 'info', label: __('Info', 'softicon-mega-menu') },
	{ value: 'help', label: __('Help', 'softicon-mega-menu') },
	{ value: 'check', label: __('Check', 'softicon-mega-menu') },
	{ value: 'grid', label: __('Grid', 'softicon-mega-menu') },
	{ value: 'menu', label: __('Menu', 'softicon-mega-menu') },
	{ value: 'book', label: __('Book', 'softicon-mega-menu') },
	{ value: 'document', label: __('Document', 'softicon-mega-menu') },
	{ value: 'image', label: __('Image', 'softicon-mega-menu') },
	{ value: 'video', label: __('Video', 'softicon-mega-menu') },
	{ value: 'calendar', label: __('Calendar', 'softicon-mega-menu') },
	{ value: 'clock', label: __('Clock', 'softicon-mega-menu') },
	{ value: 'location', label: __('Location', 'softicon-mega-menu') },
	{ value: 'globe', label: __('Globe', 'softicon-mega-menu') },
	{ value: 'search', label: __('Search', 'softicon-mega-menu') },
	{ value: 'settings', label: __('Settings', 'softicon-mega-menu') },
	{ value: 'lock', label: __('Lock', 'softicon-mega-menu') },
	{ value: 'download', label: __('Download', 'softicon-mega-menu') },
	{ value: 'arrow', label: __('Arrow', 'softicon-mega-menu') },
	{ value: 'external', label: __('External link', 'softicon-mega-menu') },
	{ value: 'briefcase', label: __('Briefcase', 'softicon-mega-menu') },
	{ value: 'flag', label: __('Flag', 'softicon-mega-menu') },
	{ value: 'bookmark', label: __('Bookmark', 'softicon-mega-menu') }
];

export const widthOptions = [
	{ label: __('Content', 'softicon-mega-menu'), value: 'content', icon: icons.content },
	{ label: __('Wide', 'softicon-mega-menu'), value: 'wide', icon: icons.wide },
	{ label: __('Full', 'softicon-mega-menu'), value: 'full', icon: icons.full },
	{ label: __('Custom', 'softicon-mega-menu'), value: 'custom', icon: icons.custom }
];

export const alignOptions = [
	{ label: __('Center', 'softicon-mega-menu'), value: 'center', icon: icons.center },
	{ label: __('Left', 'softicon-mega-menu'), value: 'left', icon: icons.left },
	{ label: __('Right', 'softicon-mega-menu'), value: 'right', icon: icons.right }
];

// the step-by-step video guide on YouTube (2:16)
export const guideUrl = 'https://www.youtube.com/watch?v=XEJpAu02Gew';

// the cards in the Help panel
export const helpCards = [
	{ href: guideUrl, label: __('Video guide', 'softicon-mega-menu'), icon: shared.video },
	{ href: 'https://wordpress.org/support/plugin/softicon-mega-menu/', label: __('Get support', 'softicon-mega-menu'), icon: shared.support },
	{ href: 'https://wordpress.org/support/plugin/softicon-mega-menu/reviews/#new-post', label: __('Rate Mega Menu', 'softicon-mega-menu'), icon: shared.star },
	{ href: 'https://wordpress.org/plugins/author/softiconai/', label: __('More plugins', 'softicon-mega-menu'), icon: shared.plugins }
];
