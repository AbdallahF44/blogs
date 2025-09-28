 <x-modal wire:model="showAllComments" title="All Comments" separator>
     <div x-data x-init="$nextTick(() => { $el.scrollTop = 0 })" class="space-y-6 overflow-y-auto max-h-[70vh]">
         <div class="space-y-6">

             {{-- التعليقات --}}
             <div class="space-y-3">
                 <h3 class="text-lg font-semibold text-base-content">Comments:</h3>

                 @forelse ($all_comments as $comment)
                     <x-card class="bg-base-200 border border-base-300 p-3 cursor-pointer"
                         wire:click="editComment({{ $comment['id'] }})">
                         <div class="flex justify-between items-center mb-1">
                             <span class="text-sm font-semibold text-gray-700">{{ $comment['user'] }}</span>
                             <span class="text-xs text-gray-500">{{ $comment['created_at'] }}</span>
                         </div>
                         <div class="text-base-content text-sm mt-2 leading-relaxed p-2 rounded bg-base-100">
                             {{ $comment['body'] }}
                         </div>
                     </x-card>
                 @empty
                     <p class="text-gray-500">There is no comments yet.</p>
                 @endforelse
             </div>
         </div>
     </div>

     <x-slot:actions>
         <x-button label="Close" color="secondary" @click="$wire.showAllComments = false" />
     </x-slot:actions>
 </x-modal>
