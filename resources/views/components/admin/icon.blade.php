@props(['name'])
<svg {{ $attributes->class(['admin-icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
@switch($name)
    @case('dashboard')<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>@break
    @case('news')<path d="M4 5h12v14H4z"/><path d="M8 9h4M8 13h4M18 8h2v10a1 1 0 0 1-1 1h-3"/>@break
    @case('category')<path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z"/>@break
    @case('announcement')<path d="M4 13V9l12-4v12L4 13zM8 14l1 5h3l-1-6"/><path d="M19 9v4"/>@break
    @case('calendar')<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18M8 14h.01M12 14h.01M16 14h.01"/>@break
    @case('document')<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>@break
    @case('gallery')<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m4 18 5-5 3 3 3-3 5 5"/>@break
    @case('village')<path d="m3 11 9-7 9 7M5 10v10h14V10M9 20v-6h6v6"/>@break
    @case('users')<circle cx="9" cy="8" r="3"/><path d="M3 20c0-4 2-6 6-6s6 2 6 6M16 5a3 3 0 0 1 0 6M17 14c3 0 4 2 4 5"/>@break
    @case('image')<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m4 18 5-5 3 3 2-2 6 5"/>@break
    @case('user')<circle cx="12" cy="8" r="4"/><path d="M4 21c0-5 3-8 8-8s8 3 8 8"/>@break
    @case('external')<path d="M14 4h6v6M20 4l-9 9"/><path d="M19 13v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h6"/>@break
    @case('menu')<path d="M4 7h16M4 12h16M4 17h16"/>@break
    @case('panel')<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16M14 9l-3 3 3 3"/>@break
    @case('logout')<path d="M10 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h5M14 8l4 4-4 4M18 12H8"/>@break
    @case('chevron-left')<path d="m15 5-7 7 7 7"/>@break
    @case('chevron-right')<path d="m9 5 7 7-7 7"/>@break
    @case('pin')<path d="M12 21c5-5 7-8 7-11a7 7 0 0 0-14 0c0 3 2 6 7 11z"/><circle cx="12" cy="10" r="2.500"/>@break
    @case('phone')<path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2z"/>@break
    @case('mail')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>@break
    @case('eye')<path d="M2 12c3-5 6-7 10-7s7 2 10 7c-3 5-6 7-10 7s-7-2-10-7z"/><circle cx="12" cy="12" r="3"/>@break
    @case('map')<path d="m9 4-6 2v14l6-2 6 2 6-2V4l-6 2z"/><path d="M9 4v14M15 6v14"/>@break
    @case('plus')<path d="M12 5v14M5 12h14"/>@break
    @case('search')<circle cx="11" cy="11" r="6.500"/><path d="m16 16 4.500 4.500"/>@break
    @case('close')<path d="m6 6 12 12M18 6 6 18"/>@break
    @case('clock')<circle cx="12" cy="12" r="8.500"/><path d="M12 7v5l3.500 2"/>@break
    @case('facebook')<path d="M14 21v-8h3l.5-3.500H14V7.500c0-1 .5-1.800 1.900-1.800h1.700V2.700C17 2.600 16 2.500 15 2.500c-2.700 0-4.500 1.600-4.500 4.600v2.400H7.500V13h3v8"/>@break
    @case('instagram')<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17 7h.01"/>@break
    @case('youtube')<rect x="2.500" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3z"/>@break
    @default<circle cx="12" cy="12" r="8"/>
@endswitch
</svg>
