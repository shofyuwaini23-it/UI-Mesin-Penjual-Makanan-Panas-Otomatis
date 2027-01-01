
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // ELEMENT
    // =====================================

    const popup = document.getElementById('recommendationPopup');

    if (!popup) return;

    const firstStep = document.getElementById('recommendationFirstStep');
    const calorieStep = document.getElementById('calorieStep');
    const nutritionStep = document.getElementById('nutritionStep');
    const allergyStep = document.getElementById('allergyStep');
    const allergyIngredientsStep = document.getElementById('allergyIngredientsStep');

    const yesButton = document.getElementById('recommendationYes');
    const noButton = document.getElementById('recommendationNo');
    const closeButton = document.getElementById('recommendationClose');

    const calorieOptions = popup.querySelectorAll('.calorie-option');
    const calorieNext = document.getElementById('calorieNext');
    const calorieBack = document.getElementById('calorieBack');
    const calorieError = document.getElementById('calorieError');

    const nutritionOptions = popup.querySelectorAll('.nutrition-option');
    const nutritionNext = document.getElementById('nutritionNext');
    const nutritionBack = document.getElementById('nutritionBack');
    const nutritionError = document.getElementById('nutritionError');

    const allergyOptions = popup.querySelectorAll('.allergy-option');
    const allergyNext = document.getElementById('allergyNext');
    const allergyBack = document.getElementById('allergyBack');
    const allergyError = document.getElementById('allergyError');

    const ingredientOptions = popup.querySelectorAll('.ingredient-option');
    const ingredientBack = document.getElementById('ingredientBack');
    const ingredientSave = document.getElementById('ingredientSave');
    const ingredientError = document.getElementById('ingredientError');
    const ingredientSelectedInfo = document.getElementById('ingredientSelectedInfo');

    const recommendationLoadingPage = document.getElementById('recommendationLoadingPage');

    const csrfToken = document.getElementById(
        'recommendationCsrfToken'
    )?.value;

    // =====================================
    // STATE
    // =====================================

    const INACTIVITY_TIME = 5000;

    let inactivityTimer = null;
    let popupAlreadyShown = false;

    let selectedCalorie = '';
    let selectedNutrition = '';
    let selectedAllergy = '';
    let selectedIngredients = [];

    // =====================================
    // POP-UP
    // =====================================

    function showRecommendationPopup() {

        if (popupAlreadyShown) return;

        popupAlreadyShown = true;

        clearTimeout(inactivityTimer);

        popup.classList.add('show');
        popup.setAttribute('aria-hidden', 'false');

        document.body.classList.add('modal-open');
    }

    function closeRecommendationPopup() {

        popup.classList.remove('show');
        popup.setAttribute('aria-hidden', 'true');

        document.body.classList.remove('modal-open');
    }

    // =====================================
    // TAMPILKAN HALAMAN LOADING
    // =====================================

    function showRecommendationLoading() {

        closeRecommendationPopup();

        if (recommendationLoadingPage) {
            recommendationLoadingPage.style.display = 'flex';
            document.body.classList.add('modal-open');
        }

        const calorie = sessionStorage.getItem('hotmeal_target_calorie');
        const nutrition = sessionStorage.getItem('hotmeal_priority_nutrition');
        const hasAllergy = sessionStorage.getItem('hotmeal_has_allergy');
        const allergyIngredients = JSON.parse(
            sessionStorage.getItem('hotmeal_allergy_ingredients') || '[]'
        );

        // Periksa token CSRF.
        if (!csrfToken) {
            console.error('Token CSRF tidak ditemukan.');
            finishRecommendation(false);
            return;
        }

        // Kirim preferensi ke Laravel.
        fetch('/recommendations/simulate', {
            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify({
                calorie: calorie,
                nutrition: nutrition,
                has_allergy: hasAllergy,
                allergy_ingredients: allergyIngredients
            })
        })

        .then(response => {

            if (!response.ok) {
                throw new Error('Gagal mengambil rekomendasi dari Laravel.');
            }

            return response.json();
        })

        .then(result => {

            if (!result.success) {
                throw new Error(
                    result.message || 'Rekomendasi gagal diproses.'
                );
            }

            // Simpan produk hasil simulasi.
            sessionStorage.setItem(
                'hotmeal_recommendation_products',
                JSON.stringify(result.data || [])
            );

            // Tampilkan hasil setelah loading 3 detik.
            setTimeout(function () {

                finishRecommendation(
                    Array.isArray(result.data) &&
                    result.data.length > 0
                );

            }, 3000);

        })

        .catch(error => {

            console.error('Recommendation error:', error);

            sessionStorage.removeItem(
                'hotmeal_recommendation_products'
            );

            setTimeout(function () {
                finishRecommendation(false);
            }, 3000);

        });
    }

    // =====================================
    // SELESAIKAN LOADING
    // =====================================

    function finishRecommendation(hasRecommendation) {

        if (recommendationLoadingPage) {
            recommendationLoadingPage.style.display = 'none';
        }

        document.body.classList.remove('modal-open');

        showRecommendationResult(hasRecommendation);
    }

    // =====================================
    // TAMPILKAN KARTU REKOMENDASI
    // =====================================

    function renderRecommendationProducts(products) {

        const resultList = document.querySelector(
            '.recommendation-result-list'
        );

        if (!resultList) return;

        resultList.replaceChildren();

        products.forEach(function (item) {

            const card = document.createElement('div');
            card.className = 'recommendation-food-card';

            const imageContainer = document.createElement('div');
            imageContainer.className = 'recommendation-food-image';

            if (item.image) {

                const image = document.createElement('img');

                image.src = item.image;
                image.alt = item.name || 'Menu HotMeal';

                imageContainer.appendChild(image);
            }

            const info = document.createElement('div');
            info.className = 'recommendation-food-info';

            const name = document.createElement('h3');
            name.textContent = item.name || 'Menu HotMeal';

            const description = document.createElement('p');
            description.className = 'recommendation-food-description';
            description.textContent =
                item.description || 'Menu makanan HotMeal.';

            const bottom = document.createElement('div');
            bottom.className = 'recommendation-food-bottom';

            const price = document.createElement('strong');

            price.textContent = 'Rp' + Number(
                item.price || 0
            ).toLocaleString('id-ID');

            const selectButton = document.createElement('button');

            selectButton.type = 'button';
            selectButton.className = 'recommendation-select-button';
            selectButton.dataset.productId = item.id;
            selectButton.textContent = 'Pilih Makanan';

            bottom.appendChild(price);
            bottom.appendChild(selectButton);

            info.appendChild(name);
            info.appendChild(description);
            info.appendChild(bottom);

            card.appendChild(imageContainer);
            card.appendChild(info);

            resultList.appendChild(card);
        });
    }

    // =====================================
    // TAMPILKAN HASIL REKOMENDASI
    // =====================================

    function showRecommendationResult(hasRecommendation) {

        const successPage = document.getElementById(
            'recommendationSuccessPage'
        );

        const emptyPage = document.getElementById(
            'recommendationEmptyPage'
        );

        if (!successPage || !emptyPage) return;

        successPage.style.display = 'none';
        emptyPage.style.display = 'none';

        if (hasRecommendation) {

            const products = JSON.parse(
                sessionStorage.getItem(
                    'hotmeal_recommendation_products'
                ) || '[]'
            );

            if (!products.length) {
                emptyPage.style.display = 'flex';
                return;
            }

            // Tampilkan maksimal 3 produk.
            renderRecommendationProducts(
                products.slice(0, 3)
            );

            successPage.style.display = 'block';

            // Ubah label agar sesuai dengan mode simulasi.
            const resultLabel = successPage.querySelector(
                '.recommendation-result-label'
            );

            if (resultLabel) {
                resultLabel.textContent = '✨ REKOMENDASI AI NUTRIREC';
            }

            // Tampilkan ringkasan preferensi.
            document.getElementById('resultCalorie').textContent =
                sessionStorage.getItem('hotmeal_target_calorie') || '-';

            document.getElementById('resultNutrition').textContent =
                sessionStorage.getItem('hotmeal_priority_nutrition') || '-';

            const allergy = sessionStorage.getItem(
                'hotmeal_has_allergy'
            );

            const ingredients = JSON.parse(
                sessionStorage.getItem(
                    'hotmeal_allergy_ingredients'
                ) || '[]'
            );

            document.getElementById('resultAllergy').textContent =
                allergy === 'Ya'
                    ? ingredients.join(', ')
                    : 'Tidak ada';

        } else {

            emptyPage.style.display = 'flex';
        }
    }

    // =====================================
    // ULANGI PREFERENSI
    // =====================================

    function repeatRecommendation() {

        document.getElementById(
            'recommendationSuccessPage'
        ).style.display = 'none';

        document.getElementById(
            'recommendationEmptyPage'
        ).style.display = 'none';

        selectedCalorie = '';
        selectedNutrition = '';
        selectedAllergy = '';
        selectedIngredients = [];

        sessionStorage.removeItem('hotmeal_target_calorie');
        sessionStorage.removeItem('hotmeal_priority_nutrition');
        sessionStorage.removeItem('hotmeal_has_allergy');
        sessionStorage.removeItem('hotmeal_allergy_ingredients');
        sessionStorage.removeItem('hotmeal_recommendation_products');

        popup.querySelectorAll(
            '.calorie-option, .nutrition-option, .allergy-option, .ingredient-option'
        ).forEach(function (option) {
            option.classList.remove('selected');
        });

        calorieNext.disabled = true;
        nutritionNext.disabled = true;
        allergyNext.disabled = true;

        firstStep.style.display = 'block';
        calorieStep.style.display = 'none';
        nutritionStep.style.display = 'none';
        allergyStep.style.display = 'none';
        allergyIngredientsStep.style.display = 'none';

        popupAlreadyShown = true;

        popup.classList.add('show');
        popup.setAttribute('aria-hidden', 'false');

        document.body.classList.add('modal-open');
    }

    document.getElementById('recommendationRepeatButton')
        ?.addEventListener('click', repeatRecommendation);

    document.getElementById('emptyRepeatButton')
        ?.addEventListener('click', repeatRecommendation);

    // =====================================
    // KEMBALI KE KATALOG
    // =====================================

    document.getElementById('emptyCatalogButton')
        ?.addEventListener('click', function () {

            window.location.href = '/products';
        });

    // =====================================
    // TIMER TANPA AKTIVITAS
    // =====================================

    function resetInactivityTimer() {

        if (popupAlreadyShown) return;

        clearTimeout(inactivityTimer);

        inactivityTimer = setTimeout(function () {
            showRecommendationPopup();
        }, INACTIVITY_TIME);
    }

    const activityEvents = [
        'pointerdown',
        'keydown',
        'wheel',
        'scroll',
        'input',
        'change'
    ];

    activityEvents.forEach(function (eventName) {

        document.addEventListener(
            eventName,
            resetInactivityTimer,
            { passive: true }
        );
    });

    // =====================================
    // HALAMAN PERTAMA
    // =====================================

    yesButton.addEventListener('click', function () {

        firstStep.style.display = 'none';
        calorieStep.style.display = 'block';
    });

    noButton.addEventListener('click', function () {
        closeRecommendationPopup();
    });

    closeButton.addEventListener('click', function () {
        closeRecommendationPopup();
    });

    // =====================================
    // HALAMAN KEDUA - TARGET KALORI
    // =====================================

    calorieOptions.forEach(function (option) {

        option.addEventListener('click', function () {

            calorieOptions.forEach(function (item) {
                item.classList.remove('selected');
            });

            option.classList.add('selected');

            selectedCalorie = option.dataset.calorie;

            calorieNext.disabled = false;
            calorieError.classList.remove('show');
        });
    });

    calorieBack.addEventListener('click', function () {

        calorieStep.style.display = 'none';
        firstStep.style.display = 'block';
    });

    calorieNext.addEventListener('click', function () {

        if (!selectedCalorie) {
            calorieError.classList.add('show');
            return;
        }

        sessionStorage.setItem(
            'hotmeal_target_calorie',
            selectedCalorie
        );

        calorieStep.style.display = 'none';
        nutritionStep.style.display = 'block';
    });

    // =====================================
    // HALAMAN KETIGA - PRIORITAS NUTRISI
    // =====================================

    nutritionOptions.forEach(function (option) {

        option.addEventListener('click', function () {

            nutritionOptions.forEach(function (item) {
                item.classList.remove('selected');
            });

            option.classList.add('selected');

            selectedNutrition = option.dataset.nutrition;

            nutritionNext.disabled = false;
            nutritionError.classList.remove('show');
        });
    });

    nutritionBack.addEventListener('click', function () {

        nutritionStep.style.display = 'none';
        calorieStep.style.display = 'block';
    });

    nutritionNext.addEventListener('click', function () {

        if (!selectedNutrition) {
            nutritionError.classList.add('show');
            return;
        }

        sessionStorage.setItem(
            'hotmeal_priority_nutrition',
            selectedNutrition
        );

        nutritionStep.style.display = 'none';
        allergyStep.style.display = 'block';
    });

    // =====================================
    // HALAMAN KEEMPAT - KONFIRMASI ALERGI
    // =====================================

    allergyOptions.forEach(function (option) {

        option.addEventListener('click', function () {

            allergyOptions.forEach(function (item) {
                item.classList.remove('selected');
            });

            option.classList.add('selected');

            selectedAllergy = option.dataset.allergy;

            allergyNext.disabled = false;
            allergyError.classList.remove('show');
        });
    });

    allergyBack.addEventListener('click', function () {

        allergyStep.style.display = 'none';
        nutritionStep.style.display = 'block';
    });

    allergyNext.addEventListener('click', function () {

        if (!selectedAllergy) {
            allergyError.classList.add('show');
            return;
        }

        sessionStorage.setItem(
            'hotmeal_has_allergy',
            selectedAllergy
        );

        allergyStep.style.display = 'none';

        if (selectedAllergy === 'Ya') {

            allergyIngredientsStep.style.display = 'block';

        } else {

            selectedIngredients = [];

            sessionStorage.setItem(
                'hotmeal_allergy_ingredients',
                JSON.stringify([])
            );

            showRecommendationLoading();
        }
    });

    // =====================================
    // HALAMAN KELIMA - PILIH BAHAN ALERGI
    // =====================================

    ingredientOptions.forEach(function (option) {

        option.addEventListener('click', function () {

            const ingredient = option.dataset.ingredient;

            if (selectedIngredients.includes(ingredient)) {

                selectedIngredients = selectedIngredients.filter(
                    function (item) {
                        return item !== ingredient;
                    }
                );

                option.classList.remove('selected');

            } else {

                selectedIngredients.push(ingredient);
                option.classList.add('selected');
            }

            ingredientSelectedInfo.textContent =
                selectedIngredients.length > 0
                    ? selectedIngredients.length +
                      ' bahan dipilih: ' +
                      selectedIngredients.join(', ')
                    : 'Belum ada bahan yang dipilih.';

            ingredientError.classList.remove('show');
        });
    });

    ingredientBack.addEventListener('click', function () {

        allergyIngredientsStep.style.display = 'none';
        allergyStep.style.display = 'block';
    });

    ingredientSave.addEventListener('click', function () {

        if (selectedIngredients.length === 0) {
            ingredientError.classList.add('show');
            return;
        }

        sessionStorage.setItem(
            'hotmeal_allergy_ingredients',
            JSON.stringify(selectedIngredients)
        );

        showRecommendationLoading();
    });
// =====================================
// PILIH MAKANAN DARI HASIL REKOMENDASI
// =====================================

document.addEventListener('click', function (event) {

    const button = event.target.closest(
        '.recommendation-select-button'
    );

    if (!button) return;

    const productId = button.dataset.productId;

    if (!productId) {
        console.error('ID produk tidak ditemukan.');
        return;
    }

    console.log('Produk dipilih:', productId);

    window.location.href = `/products/${encodeURIComponent(productId)}`;

});

    // =====================================
    // MULAI TIMER
    // =====================================

    resetInactivityTimer();

});
