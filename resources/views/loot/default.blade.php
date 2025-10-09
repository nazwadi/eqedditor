<x-editor-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Loot Editor
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="text-center">
                    <h3 class="text-lg font-medium mb-4">Loot Options</h3>
                    <a href="{{ route('editor.route', ['action' => 49]) }}"
                       class="text-blue-600 hover:text-blue-800">
                        Global Loot
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-editor-layout>
