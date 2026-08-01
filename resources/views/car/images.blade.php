<x-app-layout title="Manage Images">
    <x-layouts.main-layout title="Manage Images for {{ $car->year }} - {{ $car->maker->name }} {{ $car->model->name }}">
        <div class="p-4 flex flex-col lg:flex-row gap-6 items-start">
            <form id="images-form" action="{{ route('car.images.update', $car) }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col lg:flex-row gap-6 w-full items-start">
                @csrf
                @method('PUT')

                {{-- existing images table --}}
                <div class="w-full rounded-lg border border-gray-200 overflow-hidden">
                    <table class="w-full text-sm text-left text-gray-500 bg-white">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">Delete</th>
                                <th scope="col" class="px-6 py-3">Image</th>
                                <th scope="col" class="px-6 py-3">Position</th>
                            </tr>
                        </thead>
                        <tbody id="existing-images-body">
                            @foreach ($car->images->sortBy('position') as $image)
                                <tr class="border-t border-gray-200" data-image-row="{{ $image->id }}">
                                    <td class="px-6 py-4">
                                        <input type="checkbox" value="{{ $image->id }}"
                                            onchange="toggleDeleteImage(this, {{ $image->id }})"
                                            class="h-4 w-4 shrink-0 text-main-600 focus:ring-main-300 border-gray-300 rounded">
                                    </td>
                                    <td class="px-6 py-4">
                                        <img src="{{ asset('/storage/' . $image->image_path) }}"
                                            class="w-16 h-16 object-cover rounded-md border border-gray-200">
                                    </td>
                                    <td class="px-6 py-4">
                                        <input type="number" name="positions[{{ $image->id }}]"
                                            value="{{ old('positions.' . $image->id, $image->position) }}" min="1"
                                            class="w-24 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-main-300 focus:border-main-500">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="p-4 flex flex-col gap-2">
                        <p id="no-images-warning" class="hidden text-red-500 text-sm">
                            A car must have at least one image. Please keep or add at least one photo before saving.
                        </p>
                        @error('images')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                        <div class="flex justify-end">
                            <x-button type="submit" title="Update Images"
                                customClass="py-3 px-6 text-sm font-semibold text-white bg-accent-600 hover:bg-accent-700 rounded-lg shadow-sm shadow-accent-600/30 transition-colors duration-200 focus:outline-none" />
                        </div>
                    </div>
                </div>

                {{-- add images panel --}}
                <div class="w-full lg:w-[260px] shrink-0 rounded-lg border border-gray-200 bg-white p-6 flex flex-col items-center gap-4">
                    <label id="dropzone" for="new-images"
                        class="w-20 h-20 flex items-center justify-center rounded-lg border-2 border-dashed border-gray-300 text-gray-400 hover:text-main-600 hover:border-main-400 cursor-pointer transition-colors duration-150">
                        <svg data-lucide="plus" class="w-8 h-8"></svg>
                        <input type="file" name="images[]" id="new-images" multiple accept="image/*" class="hidden">
                    </label>
                    <button type="button" onclick="document.getElementById('new-images').click()"
                        class="w-full py-3 px-4 text-sm font-semibold text-white bg-accent-600 hover:bg-accent-700 rounded-lg shadow-sm shadow-accent-600/30 transition-colors duration-200 focus:outline-none">
                        Add Images
                    </button>
                    <ul id="new-images-preview" class="w-full flex flex-wrap gap-2"></ul>
                </div>
            </form>
        </div>
    </x-layouts.main-layout>
</x-app-layout>

<script>
    const formElement = document.getElementById('images-form');
    const inputElement = document.getElementById('new-images');
    const dropzone = document.getElementById('dropzone');
    const previewContainer = document.getElementById('new-images-preview');
    const noImagesWarning = document.getElementById('no-images-warning');

    let selectedFiles = [];
    let remainingExistingCount = {{ $car->images->count() }};

    function updateImageRequirementState() {
        const total = remainingExistingCount + selectedFiles.length;
        const submitButtons = formElement.querySelectorAll('button[type="submit"]');
        submitButtons.forEach(btn => btn.disabled = total < 1);
        noImagesWarning.classList.toggle('hidden', total >= 1);
    }

    function toggleDeleteImage(checkbox, id) {
        const existingHidden = formElement.querySelector(`input[name="deleted_images[]"][value="${id}"]`);
        const row = formElement.querySelector(`tr[data-image-row="${id}"]`);

        if (checkbox.checked) {
            if (!existingHidden) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'deleted_images[]';
                hidden.value = id;
                formElement.appendChild(hidden);
            }
            row.classList.add('opacity-40');
            remainingExistingCount -= 1;
        } else {
            if (existingHidden) existingHidden.remove();
            row.classList.remove('opacity-40');
            remainingExistingCount += 1;
        }
        updateImageRequirementState();
    }

    function renderPreviews(files) {
        previewContainer.innerHTML = "";

        for (const file of files) {
            const fileReader = new FileReader();
            fileReader.onload = (e) => {
                const container = document.createElement('li');
                container.className = "relative";
                container.innerHTML = `
                    <img src="${e.target.result}" class="w-16 h-16 object-cover rounded-md border border-gray-200"/>
                    <button type="button" class="absolute -top-2 -right-2 bg-gray-200 rounded-full p-0.5 hover:bg-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                    </button>
                `;
                container.querySelector('button').onclick = () => removeFile(file);
                previewContainer.appendChild(container);
            };
            fileReader.readAsDataURL(file);
        }
    }

    function setFiles(fileList) {
        selectedFiles = Array.from(fileList);
        const dataTransfer = new DataTransfer();
        for (const file of selectedFiles) {
            dataTransfer.items.add(file);
        }
        inputElement.files = dataTransfer.files;
        renderPreviews(selectedFiles);
        updateImageRequirementState();
    }

    function addFiles(newFiles) {
        setFiles([...selectedFiles, ...Array.from(newFiles)]);
    }

    function removeFile(fileToRemove) {
        setFiles(selectedFiles.filter(f => f !== fileToRemove));
    }

    inputElement.addEventListener("change", (e) => {
        addFiles(e.target.files);
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('border-main-500', 'bg-main-50');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('border-main-500', 'bg-main-50');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        const droppedFiles = Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/'));
        addFiles(droppedFiles);
    });
</script>