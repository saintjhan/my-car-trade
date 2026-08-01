<form action="{{ route('car.search') }}" method="GET"
    class="flex flex-col md:flex-row bg-white rounded-md p-4 w-full gap-4 z-10">
    <div class="grid grid-cols-2 sm:grid-cols-3  lg:grid-cols-5 gap-4 w-full">
        <x-maker-selector />
        <x-model-selector />
        <x-state-selector />
        <x-city-selector />
        <x-car-type-selector />
        <x-input-field name="yearFrom" placeholder="Year from" />
        <x-input-field name="yearTo" placeholder="Year to" />
        <x-input-field name="priceFrom" placeholder="Price from" />
        <x-input-field name="priceTo" placeholder="Price to" />
        <x-fuel-type-selector />
    </div>
    <div class="flex flex-col md:max-w-[100px] w-full gap-2 items-center justify-center">
        <x-button title="Reset"
            customClass="duration-500 flex gap-2 items-center justify-center w-full py-3 px-3  text-sm tracking-wider border-main-600 border-2 font-semibold text-main-600  hover:bg-main-600 hover:text-white focus:outline-none rounded-md  " />
        <x-button title="Search" type="submit" />
    </div>
</form>

<script>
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
