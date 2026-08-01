<x-app-layout title="Add New Car">
    <x-layouts.main-layout title="Add New Car">
        <div class="p-4">
            <form id="car-form" action="{{ route('car.store') }}" method="POST"
                class="flex w-full flex-col xl:flex-row gap-4 " enctype="multipart/form-data">
                @csrf
                {{-- form field --}}
                <div class="flex gap-6 w-full flex-col ">
                    {{-- makers , models , year --}}
                    <div class="flex gap-4 w-full">
                        <x-maker-selector label="Maker" />
                        <x-model-selector label="Model" :maker-id="old('maker_id')" />
                        <x-input-field name="year" placeholder="Year" label="Year" labelClass="font-medium	" />
                    </div>
                    {{-- Car Type --}}
                    <div>
                        <x-car-type-selector type="radio" />
                    </div>
                    {{-- price , vin code , mileage --}}
                    <div class="flex gap-4 w-full">

                        <x-input-field name="price" placeholder="Price" label="Price" labelClass="font-medium	" />
                        <x-input-field name="vin" placeholder="Vin Code" label="Vin Code"
                            labelClass="font-medium	" />
                        <x-input-field name="mileage" placeholder="Mileage" label="Mileage (ml)"
                            labelClass="font-medium	" />
                    </div>
                    {{-- Fuel Types --}}
                    <div>
                        <x-fuel-type-selector type="radio" />
                    </div>
                    {{-- state and city --}}
                    <div class="flex gap-4 w-full">
                        <x-state-selector label="State/Region" />
                        <x-city-selector label="City" :state-id="old('state_id')" />
                    </div>
                    {{-- address and phone --}}
                    <div class="flex gap-4 w-full">
                        <x-input-field name="address" placeholder="Addess" label="Addess" labelClass="font-medium" />
                        <x-input-field name="phone" placeholder="Phone" label="Phone" labelClass="font-medium	" />
                    </div>
                    {{-- car features --}}
                    <div>
                        <x-car-features-selector />
                    </div>
                    {{-- description --}}
                    <div>
                        <textarea name="description" id="description" cols="30" rows="10" placeholder="Enter car description"
                            class="block w-full px-4 py-3 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
                    </div>
                    {{-- submit and reset big screen --}}
                    <div class="hidden xl:flex  w-full  items-center justify-end">
                        <div class="max-w-[300px] flex w-full gap-4">
                            <x-button title="Reset"
                                customClass="duration-500 flex gap-2 items-center justify-center w-full py-3 px-3  text-sm tracking-wider border-main-600 border-2 font-semibold text-main-600  hover:bg-main-600 hover:text-white focus:outline-none rounded-md  " />
                            <x-button title="Create" type="submit" />
                        </div>
                    </div>

                </div>
                <span class="bg-gray-200 w-[2px]"></span>
                {{-- image upload --}}
                <div class=" border border-dashed border-gray-300 rounded-lg p-4 w-full xl:max-w-[500px] max-h-[200px]">
                    {{-- image upload --}}
                    <div id="dropzone"
                        class="flex flex-col justify-center w-full items-center bg-gray-50 rounded-lg border-2 border-dashed border-gray-300 h-full transition-colors duration-150">
                        <label for="images" class="flex flex-col items-center justify-center w-full h-full">
                            <svg data-lucide="image" class="w-12 h-12 text-gray-400"></svg>
                            <p class="text-gray-600 text-sm">Drag and drop images here</p>
                            <p class="text-gray-600 text-xs">Or click to select images</p>
                            <input type="file" name="images[]" id="images" multiple class="hidden">
                        </label>
                    </div>
                    {{-- image preview --}}
                    {{-- image preview --}}
                    <ul id="images-preview" class="flex flex-wrap gap-4 mt-4">
                    </ul>
                    @error('images')
                        <span id="images-error" class="text-red-500 text-sm block mt-2">{{ $message }}</span>
                    @enderror

                </div>

        </div>
        <div class="flex xl:hidden  w-full  items-center justify-center sm:justify-end">
            <div class="sm:max-w-[300px] flex w-full gap-4">
                <x-button title="Reset"
                    customClass="duration-500 flex gap-2 items-center justify-center w-full py-3 px-3  text-sm tracking-wider border-main-600 border-2 font-semibold text-main-600  hover:bg-main-600 hover:text-white focus:outline-none rounded-md  " />
                <x-button title="Create" type="submit" />
            </div>
        </div>
        </form>
        </div>
    </x-layouts.main-layout>
</x-app-layout>
<script>
    const inputElement = document.getElementById('images');
    const dropzone = document.getElementById('dropzone');
    const formElement = document.getElementById('car-form');
    const previewContainer = document.getElementById('images-preview');

    let selectedFiles = [];

    function renderPreviews(files) {
        previewContainer.innerHTML = "";

        for (const file of files) {
            const fileReader = new FileReader();
            fileReader.onload = (e) => {
                const container = document.createElement('div');
                container.className = "relative";
                container.innerHTML = `
                    <img src="${e.target.result}" class="w-[150px] h-[150px] object-cover rounded-lg border border-gray-300"/>
                    <button type="button" class="absolute top-0 right-0 bg-gray-200 rounded-full p-1 hover:bg-gray-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="x" class="lucide lucide-x w-4 h-4"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>
                    </button>
                `;
                container.querySelector('button').onclick = () => {
                    removeFile(file);
                };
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

        const imagesError = document.getElementById('images-error');
        if (imagesError && selectedFiles.length > 0) {
            imagesError.style.display = 'none';
        }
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

    formElement.addEventListener('submit', (e) => {
        const formData = new FormData(formElement);
        for (const file of inputElement.files) {
            formData.append('images[]', file);
        }
        for (const [key, value] of formData.entries()) {
            console.log(key, value);
        }
    });

    const stateSelect = document.getElementById('state_id');
    const citySelect = document.getElementById('city_id');
    const makerSelect = document.getElementById('maker_id');
    const modelSelect = document.getElementById('model_id');

    function resetSelect(select, placeholder) {
        select.innerHTML = `<option value="" selected hidden>${placeholder}</option>`;
    }

    function populateSelect(select, items) {
        select.innerHTML = '<option value="" selected hidden>-- Select --</option>';
        items.forEach((item) => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = item.name;
            select.appendChild(option);
        });
    }

    if (stateSelect && citySelect) {
        stateSelect.addEventListener('change', () => {
            if (!stateSelect.value) {
                resetSelect(citySelect, 'City');
                return;
            }
            fetch(`/api/cities?state_id=${stateSelect.value}`)
                .then((res) => res.json())
                .then((cities) => populateSelect(citySelect, cities))
                .catch((err) => console.error('Failed to load cities:', err));
        });
    }

    if (makerSelect && modelSelect) {
        makerSelect.addEventListener('change', () => {
            if (!makerSelect.value) {
                resetSelect(modelSelect, 'Model');
                return;
            }
            fetch(`/api/models?maker_id=${makerSelect.value}`)
                .then((res) => res.json())
                .then((models) => populateSelect(modelSelect, models))
                .catch((err) => console.error('Failed to load models:', err));
        });
    }
</script>
