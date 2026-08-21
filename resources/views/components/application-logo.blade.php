<svg width="700" height="60" viewBox="0 0 900 260" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="dark" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#111827"/>
            <stop offset="100%" stop-color="#374151"/>
        </linearGradient>

        <linearGradient id="light" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#ffffff"/>
            <stop offset="100%" stop-color="#d1d5db"/>
        </linearGradient>

        <filter id="shadow" x="-30%" y="-30%" width="160%" height="160%">
            <feDropShadow
                dx="0"
                dy="8"
                stdDeviation="8"
                flood-color="#000000"
                flood-opacity="0.18"
            />
        </filter>
    </defs>

    <!-- Background -->
    <rect width="900" height="260" fill="#ffffff"/>

    <!-- ===================== -->
    <!-- FA MONOGRAM -->
    <!-- ===================== -->

    <g transform="translate(35 35)" filter="url(#shadow)">

        <!-- Top F -->
        <path
            d="M20 25
               L105 25
               L130 40
               L130 65
               L75 65
               L75 92
               L120 92
               L145 107
               L145 132
               L75 132
               L75 190
               L20 160
               Z"
            fill="url(#dark)"
        />

        <!-- White F highlights -->
        <path
            d="M20 25
               L45 40
               L45 165
               L20 150
               Z"
            fill="url(#light)"
        />

        <path
            d="M45 40
               L105 40
               L130 55
               L130 65
               L75 65
               L45 48
               Z"
            fill="#f3f4f6"
        />

        <!-- A -->
        <path
            d="M105 125
               L155 95
               L205 125
               L205 205
               L180 190
               L180 155
               L155 140
               L130 155
               L130 205
               L105 190
               Z"
            fill="url(#dark)"
        />

        <!-- A top highlight -->
        <path
            d="M155 95
               L180 110
               L180 145
               L155 130
               L130 145
               L130 125
               Z"
            fill="url(#light)"
        />

        <!-- A right face -->
        <path
            d="M180 110
               L205 125
               L205 205
               L180 190
               Z"
            fill="#1f2937"
        />

    </g>

</svg>
