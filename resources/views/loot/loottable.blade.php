<x-editor-layout>
    <x-slot name="breadcrumbs">
        <a href="/index.php?editor=loot">Loot Editor</a> >>
        @if($currzone)
            <a href="#">{{ ucwords(str_replace('_', ' ', $currzone)) }}</a> >>
        @endif
        {{ $npc_name }} ({{ $npcid }})
    </x-slot>

    @if(!$loottable_id)
        {{-- No loottable assigned --}}
        <div class="table_container" style="width: 350px;">
            <div class="table_header">
                <div style="float: right;">
                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=11">
                        <img src="/images/create.gif" border="0" title="Change LootTable">
                    </a>
                </div>
                No Assigned or Valid Loottable
            </div>
            <div class="table_content">
                <center>
                    No Valid Loottable Currently Assigned<br><br>
                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=11">Click here to change</a><br>
                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=46">Click here to import loot from Magelo</a>
                </center>
            </div>
        </div>
    @else
        {{-- Loottable assigned --}}
        <div class="table_container" style="width: 350px">
            <div class="table_header">
                <div style="float: right;">
                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=11" title="Change Loottable">
                        <img src="/images/create.gif" border="0">
                    </a>&nbsp;
                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&ltid={{ $loottable_id }}&action=36" title="Apply Loottable to Multiple NPCs">
                        <img src="/images/last.gif" border="0">
                    </a>&nbsp;
                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=34"
                       onclick="return confirm('Really remove this loottable from the selected NPC?');"
                       title="Drop this Loottable">
                        <img src="/images/minus2.gif" border="0">
                    </a>
                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=16&ltid={{ $loottable_id }}"
                       onclick="return confirm('Really Delete Loottable {{ $loottable_id }}?');"
                       title="Delete Loottable">
                        <img src="/images/remove3.gif" border="0">
                    </a>
                </div>
                    <?php
                    $new_loottable_name = substr($loottable_name, 0, 18);
                    if ($new_loottable_name != $loottable_name)
                        $new_loottable_name = "$new_loottable_name...";
                    ?>
                Loottable {{ $loottable_id }}: "<a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=1">{{ $new_loottable_name }}</a>"
            </div>
            <div class="table_content">
                <strong>Cash Loot [<a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=1">edit</a>]:</strong><br>
                <div style="padding: 5px 0px 0px 20px;">
                    <strong>Min Cash:</strong> {{ $mincash }}<br>
                    <strong>Max Cash:</strong> {{ $maxcash }}<br>
                </div><br>

                <strong>Content Control:</strong>
                <div style="padding: 5px 0px 0px 20px;">
                    <strong>Min Expansion:</strong> {{ $min_expansion ?? -1 }}<br>
                    <strong>Max Expansion:</strong> {{ $max_expansion ?? -1 }}<br>
                    <strong>Content Flags:</strong> {{ $content_flags ? $content_flags : 'N/A' }}<br>
                    <strong>Content Flags Disabled:</strong> {{ $content_flags_disabled ? $content_flags_disabled : 'N/A' }}<br>
                </div>

                <div style="padding: 10px 0px 0px 0px;">
                    <strong>NPCs using this loottable:</strong> {{ $usage['count'] ?? 0 }}
                    @if($usage && !request()->has('display_usage'))
                        [<a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&display_usage=1">show</a>]
                    @elseif($usage && request()->has('display_usage'))
                        [<a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}">hide</a>]
                        @foreach($usage['mobs'] as $mob)
                            <br>&nbsp;&nbsp;&nbsp;{{ $mob['id'] }}: {{ $mob['name'] }}
                        @endforeach
                    @endif
                </div>

                <div style="padding: 5px 0px 0px 0px;">
                    <strong>Lootdrops associated with this loottable:</strong> {{ $lootdrop_count }}
                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=22&ltid={{ $loottable_id }}">
                        <img src="/images/add.gif" border="0" title="Add a Lootdrop to this Loottable">
                    </a>
                </div>

                <div style="padding: 10px 0px 0px 0px;">
                    <center><a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&action=46">Click here to import loot from Magelo</a></center>
                </div>
            </div>
        </div><br>

        {{-- Display Lootdrops --}}
        @if($lootdrop_count > 0)
            @foreach($lootdrops as $lootdrop)
                <br>
                <div class="table_container">
                    <div class="table_header">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td>Lootdrop: {{ $lootdrop['id'] }} - "{{ $lootdrop['name'] }}"</td>
                                <td>Mindrop: {{ $lootdrop['mindrop'] }}</td>
                                <td>Droplimit: {{ $lootdrop['droplimit'] }}</td>
                                <td>Multiplier: {{ $lootdrop['multiplier'] }}</td>
                                <td>Min: {{ $lootdrop['multiplier_min'] }}</td>
                                <td>Probability: {{ $lootdrop['probability'] }}</td>
                                <td align="right">
                                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&ltid={{ $loottable_id }}&ldid={{ $lootdrop['id'] }}&action=7">
                                        <img src="/images/edit2.gif" border="0" title="Edit this Lootdrop">
                                    </a>
                                    <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&ldid={{ $lootdrop['id'] }}&action=23">
                                        <img src="/images/add.gif" border="0" title="Add an Item to this Lootdrop Table">
                                    </a>
                                    <a onclick="return confirm('Really delete Lootdrop {{ $lootdrop['id'] }}?');"
                                       href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&ltid={{ $loottable_id }}&ldid={{ $lootdrop['id'] }}&action=26">
                                        <img src="/images/remove2.gif" border="0" title="Permanently delete this Lootdrop">
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <table class="table_content2" width="100%">
                        @if(isset($lootdrop['items']) && count($lootdrop['items']) > 0)
                            <tr>
                                <th align="center" width="8%">Item ID</th>
                                <th align="center" width="31%">Item Name</th>
                                <th align="center" width="5%">Flag</th>
                                <th align="center" width="7%">Equip</th>
                                <th align="center" width="7%">Charges</th>
                                <th align="center" width="7%">Min<br>Level</th>
                                <th align="center" width="7%">Max<br>Level</th>
                                <th align="center" width="8%">Mult</th>
                                <th align="center" width="8%">Chance</th>
                                <th width="13%">&nbsp;</th>
                            </tr>
                                <?php $x = 0; ?>
                            @foreach($lootdrop['items'] as $item)
                                <tr bgcolor="#<?php echo ($x % 2 == 0) ? 'BBBBBB' : 'AAAAAA'; ?>">
                                    <td align="center">
                                        <a href="/index.php?editor=items&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&id={{ $item['item_id'] }}&action=2">{{ $item['item_id'] }}</a>
                                    </td>
                                    <td align="center">
                                        {{ $item['item_name'] ?? 'Item ' . $item['item_id'] }}
                                        <span>[<a href="https://lucy.allakhazam.com/item.html?id={{ $item['item_id'] }}" target="_blank">lucy</a>]</span>
                                    </td>
                                    <td align="center">&nbsp;</td>
                                    <td align="center">
                                        @if($item['equip_item'] == 0) No
                                        @elseif($item['equip_item'] == 1) Yes
                                        @else Force
                                        @endif
                                    </td>
                                    <td align="center">{{ $item['item_charges'] }}</td>
                                    <td align="center">{{ $item['minlevel'] }}</td>
                                    <td align="center">{{ $item['maxlevel'] }}</td>
                                    <td align="center">{{ $item['multiplier'] }}</td>
                                    <td align="center">{{ $item['chance'] }}%</td>
                                    <td align="right">
                                        <a href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&ldid={{ $lootdrop['id'] }}&itemid={{ $item['item_id'] }}&action=5">
                                            <img src="/images/edit2.gif" border="0" title="Edit Lootdrop Item">
                                        </a>
                                        <a onclick="return confirm('Really remove item {{ $item['item_id'] }} from Lootdrop {{ $lootdrop['id'] }}?');"
                                           href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&ldid={{ $lootdrop['id'] }}&itemid={{ $item['item_id'] }}&action=17">
                                            <img src="/images/remove3.gif" border="0" title="Remove Item">
                                        </a>
                                    </td>
                                </tr>
                                    <?php $x++; ?>
                            @endforeach
                            <tr bgcolor="#000000">
                                <td colspan="10" align="right">
                                    <a title="Set chance for all items on this table to 10"
                                       href="/index.php?editor=loot&z={{ $currzone }}&zoneid={{ $currzoneid }}&npcid={{ $npcid }}&ldid={{ $lootdrop['id'] }}&action=18"
                                       style="color:yellow;">Normalize Drops</a>
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td align="left" width="100%" style="padding: 10px;">No items currently assigned to this lootdrop</td>
                            </tr>
                        @endif
                    </table>
                </div>
            @endforeach
        @endif
    @endif

</x-editor-layout>
