<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TAKP Database Editor</title>

    <link rel="stylesheet" href="{{ asset('css/editor.css') }}">
</head>
<body>
<div id="container">
    {{-- Header with logo --}}
    <div id="header">
        <div class="center">
            <a href="index.php">
                <img src="{{ asset('images/logo.png') }}" title="Home" style="border: 0; width: 75%;" alt="TAKP Editor Banner">
            </a>
        </div>
    </div>
    <div class="center"><H1 style="color:red">takproject.org</H1></div>

    {{-- Navigation Menu --}}
    <div id="menubar">
        <div class="off"><a href="?editor=npc">NPCs</a></div>
        <div class="on"><a href="?editor=loot">Loot</a></div>
        <div class="off"><a href="?editor=spawn">Spawns</a></div>
        <div class="off"><a href="?editor=merchant">Merchants</a></div>
        <div class="off"><a href="?editor=spellops">Spells</a></div>
        <div class="off"><a href="?editor=faction">Factions</a></div>
        <div class="off"><a href="?editor=tradeskill">Tradeskills</a></div>
        <div class="off"><a href="?editor=zone">Zones</a></div>
        <div class="off"><a href="?editor=misc">Misc</a></div>
        <div class="off"><a href="?editor=server">Server</a></div>
        <br><br>
        <div class="off"><a href="?editor=items">Items</a></div>
        <div class="off"><a href="?editor=player">Players</a></div>
        <div class="off"><a href="?editor=account">Accounts</a></div>
        <div class="off"><a href="?editor=guild">Guilds</a></div>
        <div class="off"><a href="?editor=aa">AAs</a></div>
        <div class="off"><a href="?editor=qglobal">QGlobals</a></div>
        <div class="off"><a href="?editor=util">Utilities</a></div>
        <div class="off"><a href="?editor=inv">Inventory</a></div>
        <div class="off"><a href="?editor=keys">Keys</a></div>
        <br>
        <div class="off"><a href="?editor=content">Content Flags</a></div>
        <div class="off"><a href="?editor=databuckets">Data Buckets</a></div>
        <div style="float: right;"><a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></div>
        <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
            @csrf
        </form>
        <br><br>
    </div>

    {{-- Search Bar --}}
    <div id="searchbar">
        <form method="GET" action="{{ route('editor.route') }}">
            <strong>1:</strong>
            <select name="z">
                <option>sebilis</option>
            </select>
            and
            <select name="npcname">
                <option>Trakanon</option>
            </select>
            or <strong>2:</strong>
            <select name="search_type">
                <option>NPCID</option>
            </select>
            <input type="submit" value="GO">
            or <strong>3:</strong> Enter Item ID
            <input type="text" name="itemid" size="10">
            <input type="submit" value="GO">
        </form>
    </div>

    {{-- Main Content --}}
    <div id="content">
        {{-- Page Title with breadcrumbs --}}
        @if(isset($breadcrumbs))
            <div class="page_title">{!! $breadcrumbs !!}</div>
        @endif

        {{ $slot }}
    </div>
</div>
</body>
</html>
