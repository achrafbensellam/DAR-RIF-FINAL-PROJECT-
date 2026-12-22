<svg class="art mx-auto block max-h-44 w-full" viewBox="0 0 260 190" fill="none" aria-hidden="true">
    <defs>
        <linearGradient id="stone" x1="0" x2="1" y2=".2"><stop stop-color="#b98252"/><stop offset=".14" stop-color="#f5d7ae"/><stop offset=".56" stop-color="#fff1dd"/><stop offset=".94" stop-color="#d7ac7f"/><stop offset="1" stop-color="#a27245"/></linearGradient>
        <linearGradient id="gold" x2="1" y2=".3"><stop stop-color="#844008"/><stop offset=".2" stop-color="#e09924"/><stop offset=".46" stop-color="#ffe28a"/><stop offset=".85" stop-color="#c98218"/><stop offset="1" stop-color="#854508"/></linearGradient>
        <pattern id="planks" width="15" height="160" patternUnits="userSpaceOnUse"><rect width="15" height="160" fill="#092e50"/><path d="M1 0V160" stroke="#235176"/><path d="M14 0V160" stroke="#041d38" stroke-width="2"/></pattern>
        <radialGradient id="floor"><stop stop-color="#432709" stop-opacity=".4"/><stop offset="1" stop-color="#432709" stop-opacity="0"/></radialGradient>
    </defs>
    <ellipse cx="122" cy="178" rx="117" ry="11" fill="url(#floor)"/>
    <path d="M41 176V77Q41 29 113 6Q185 29 185 77V176Z" fill="url(#stone)" stroke="#c18d5b" stroke-width="2"/>
    <path d="M49 78Q49 36 113 15Q177 36 177 78" stroke="#bc8755" stroke-dasharray="3 5" stroke-width="7"/>
    <path d="M58 175V80Q58 42 113 24Q168 42 168 80V175Z" fill="url(#planks)" stroke="#04172d" stroke-width="3"/>
    <path d="M113 26V174" stroke="#021525" stroke-width="3"/>
    <path d="M39 80H59M167 80H187M39 173H59" stroke="url(#stone)" stroke-width="9"/>
    <g fill="url(#gold)">
        @foreach ([72,94,132,154] as $x)
            <circle cx="{{ $x }}" cy="69" r="3"/><circle cx="{{ $x }}" cy="117" r="3"/><circle cx="{{ $x }}" cy="155" r="3"/>
        @endforeach
    </g>
    <circle cx="113" cy="93" r="11" stroke="url(#gold)" stroke-width="4"/><circle cx="113" cy="81" r="6" fill="url(#gold)"/>
    <g data-shackle style="transform-box:fill-box;transform-origin:left bottom">
        <path d="M170 134V108a17 17 0 0 1 34 0V134" stroke="#8d500f" stroke-width="11" stroke-linecap="round"/>
        <path d="M170 134V108a17 17 0 0 1 34 0V134" stroke="url(#gold)" stroke-width="8" stroke-linecap="round"/>
    </g>
    <rect x="157" y="125" width="60" height="54" rx="8" fill="url(#gold)" stroke="#945614" stroke-width="2"/>
    <rect x="161" y="129" width="52" height="46" rx="6" stroke="#ffefb6"/>
    <path d="M187 134L205 152L187 170L169 152Z" stroke="#8e500f" stroke-width="1.5"/>
    <path d="M184 152a6 6 0 1 1 6 0l2 9h-10Z" fill="#552c0a"/>
</svg>
