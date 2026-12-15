<?php
declare(strict_types=1);

/**
 * أيقونات SVG احترافية بهوية المنصة (خط موحد، لون موروث من النص).
 * لا تُستخدم أيقونات emoji في الواجهة نهائياً؛ أي رمز قديم في البيانات
 * أو القوالب يُستبدل هنا بأيقونة SVG مقابلة قبل العرض.
 */
function svg_icon(string $name): string
{
    $paths = [
        'home' => '<path d="m3 10.5 9-7.5 9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-6h6v6"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.5 3-5.5 6.5-5.5s6.5 2 6.5 5.5"/><path d="M16 5.5a3.5 3.5 0 0 1 0 6.5M17.5 14.7c2.4.6 4 2.4 4 5.3"/>',
        'book' => '<path d="M12 6c-2-1.5-5-2-8-2v14c3 0 6 .5 8 2 2-1.5 5-2 8-2V4c-3 0-6 .5-8 2Z"/><path d="M12 6v14"/>',
        'books' => '<path d="M4 3v18M8 3v18"/><path d="m12.5 4.5 3.8-1 4.2 15.5-3.8 1Z"/><path d="M2 21h20"/>',
        'pencil' => '<path d="M17 3a2.8 2.8 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>',
        'megaphone' => '<path d="m3 11 18-5v12L3 13Z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
        'video' => '<rect x="2" y="6" width="13" height="12" rx="2"/><path d="m15 10.5 7-3.5v10l-7-3.5"/>',
        'message' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/>',
        'help' => '<circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
        'lock' => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
        'shield' => '<path d="M12 22s8-3.5 8-10V5l-8-3-8 3v7c0 6.5 8 10 8 10Z"/><path d="m9 11.5 2 2 4-4"/>',
        'key' => '<circle cx="8" cy="16" r="5"/><path d="m11.5 12.5 9.5-9.5M16 8l3 3"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'check-circle' => '<circle cx="12" cy="12" r="10"/><path d="m8.5 12.5 2.5 2.5 5-5.5"/>',
        'x' => '<path d="M18 6 6 18M6 6l12 12"/>',
        'x-circle' => '<circle cx="12" cy="12" r="10"/><path d="m15 9-6 6M9 9l6 6"/>',
        'alert' => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/>',
        'star' => '<path d="m12 2 3 6.6 7 .8-5.2 4.8 1.4 7L12 17.8 5.8 21.2l1.4-7L2 9.4l7-.8Z"/>',
        'bulb' => '<path d="M9 18h6M10 22h4"/><path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.4 1 2.3h6c0-.9.4-1.8 1-2.3A7 7 0 0 0 12 2Z"/>',
        'sparkles' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8Z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8Z"/>',
        'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        'school' => '<path d="M3 21h18M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6M12 8h.01"/>',
        'landmark' => '<path d="M3 22h18M6 18v-7M10 18v-7M14 18v-7M18 18v-7"/><path d="m12 2 9 5H3Z"/>',
        'graduation' => '<path d="m2 9 10-5 10 5-10 5Z"/><path d="M6 11.5V16c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5M22 9v5"/>',
        'phone' => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M12 18h.01"/>',
        'mail' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'bell' => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a2 2 0 0 0 3.4 0"/>',
        'ban' => '<circle cx="12" cy="12" r="10"/><path d="m5 5 14 14"/>',
        'send' => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
        'refresh' => '<path d="M21 12a9 9 0 1 1-2.6-6.4M21 3v6h-6"/>',
        'signal' => '<path d="M4.9 19.1a10 10 0 0 1 0-14.2M7.8 16.2a6 6 0 0 1 0-8.4M16.2 7.8a6 6 0 0 1 0 8.4M19.1 4.9a10 10 0 0 1 0 14.2"/><circle cx="12" cy="12" r="1" fill="currentColor"/>',
        'film' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M7 4v16M17 4v16M2 9h5M2 15h5M17 9h5M17 15h5"/>',
        'trophy' => '<path d="M8 21h8M12 17v4M7 4h10v6a5 5 0 0 1-10 0Z"/><path d="M7 6H4a2 2 0 0 0 2 4h1M17 6h3a2 2 0 0 1-2 4h-1"/>',
        'globe' => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20Z"/>',
        'target' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'clipboard' => '<rect x="6" y="4" width="12" height="18" rx="2"/><path d="M9 4a3 3 0 0 1 6 0M9 12h6M9 16h4"/>',
        'upload' => '<path d="M12 16V4m0 0 4 4m-4-4L8 8"/><path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>',
        'inbox' => '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.7 4H7.3a2 2 0 0 0-1.8 1.1Z"/>',
        'save' => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/>',
        'zap' => '<path d="M13 2 4 14h6l-1 8 9-12h-6Z"/>',
        'flask' => '<path d="M9 3h6M10 3v6L4.5 19a2 2 0 0 0 1.8 3h11.4a2 2 0 0 0 1.8-3L14 9V3"/><path d="M7.5 15h9"/>',
        'dna' => '<path d="M7 3c0 6 10 6 10 12M17 3c0 6-10 6-10 12M7 21c0-2.5 1.7-4 4-5M17 21c0-2.5-1.7-4-4-5M8.5 6h7M8.5 18h7"/>',
        'compass' => '<circle cx="12" cy="12" r="10"/><path d="m16 8-2.5 5.5L8 16l2.5-5.5Z"/>',
        'map' => '<path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2-6-2ZM9 4v14M15 6v14"/>',
        'laptop' => '<rect x="4" y="4" width="16" height="12" rx="2"/><path d="M2 20h20"/>',
        'file' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M9 13h6M9 17h4"/>',
        'leaf' => '<path d="M11 20A7 7 0 0 1 4 13c0-5 4-9 16-9 0 12-4 16-9 16Z"/><path d="M4 21c4-6 8-10 12-12"/>',
        'languages' => '<path d="m5 8 6 6M4 14l6-6 2-3M2 5h12M7 2h1M22 22l-5-10-5 10M14 18h6"/>',
        'ruler' => '<path d="M3 17 17 3l4 4L7 21Z"/><path d="m8 16 1.5 1.5M11 13l1.5 1.5M14 10l1.5 1.5"/>',
        'snowflake' => '<path d="M12 2v20M4 6l16 12M20 6 4 18M12 2l-2 3m2-3 2 3M12 22l-2-3m2 3 2-3"/>',
        'mic' => '<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0M12 19v3"/>',
        'mic-off' => '<path d="m3 3 18 18"/><path d="M9 5a3 3 0 0 1 6 0v5M9 10v1a3 3 0 0 0 5 2.2M5 10a7 7 0 0 0 11.5 5.4M12 19v3"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'dot' => '<circle cx="12" cy="12" r="6" fill="currentColor" stroke="none"/>',
    ];
    $inner = $paths[$name] ?? $paths['sparkles'];
    return '<svg class="ui-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $inner . '</svg>';
}

/** استبدال أي emoji متبقٍ في HTML المعروض بأيقونة SVG مقابلة. */
function replace_emoji_icons(string $html): string
{
    $map = [
        '🏠' => 'home', '👤' => 'user', '👥' => 'users', '👨' => 'user',
        '📚' => 'books', '📖' => 'book', '📝' => 'pencil', '✏️' => 'pencil', '✏' => 'pencil', '✍️' => 'pencil', '✍' => 'pencil',
        '📢' => 'megaphone', '🎥' => 'video', '📹' => 'video', '🎬' => 'film', '📼' => 'film',
        '💬' => 'message', '❓' => 'help', '📅' => 'calendar',
        '🔐' => 'lock', '🔒' => 'lock', '🛡️' => 'shield', '🛡' => 'shield', '🔑' => 'key',
        '🚪' => 'logout', '⚙️' => 'settings', '⚙' => 'settings',
        '✅' => 'check-circle', '✓️' => 'check', '✓' => 'check',
        '❌' => 'x-circle', '✕' => 'x', '⚠️' => 'alert', '⚠' => 'alert', '🚨' => 'alert',
        '⭐️' => 'star', '⭐' => 'star', '🌟' => 'star', '★' => 'star',
        '💡' => 'bulb', '🎉' => 'sparkles', '👁️' => 'eye', '👁' => 'eye',
        '🏫' => 'school', '🏛️' => 'landmark', '🏛' => 'landmark', '🕌' => 'landmark',
        '🎓' => 'graduation', '📱' => 'phone', '📧' => 'mail', '✉️' => 'mail', '✉' => 'mail',
        '🔔' => 'bell', '🚫' => 'ban', '➡️' => 'send', '➤' => 'send',
        '🔄' => 'refresh', '📡' => 'signal', '🏆' => 'trophy', '🌐' => 'globe',
        '🎯' => 'target', '📋' => 'clipboard', '📤' => 'upload', '📭' => 'inbox',
        '💾' => 'save', '⚡' => 'zap', '🧪' => 'flask', '🧬' => 'dna',
        '🧭' => 'compass', '🗺️' => 'map', '🗺' => 'map', '💻' => 'laptop',
        '📑' => 'file', '🌿' => 'leaf', '🔤' => 'languages', '📐' => 'ruler',
        '❄️' => 'snowflake', '❄' => 'snowflake', '🎙️' => 'mic', '🎙' => 'mic',
        '🔇' => 'mic-off', '➕' => 'plus', '🔴' => 'dot', '🟢' => 'dot',
    ];
    $replace = [];
    foreach ($map as $emoji => $name) {
        $replace[$emoji] = svg_icon($name);
    }
    return strtr($html, $replace);
}
