<script setup lang="ts">
import {onMounted, reactive} from 'vue';
import {useAuthStore} from '@/stores/auth';
import {useRoute, useRouter} from 'vue-router';
import {apiRequest} from "@/services/api.js";

const auth = useAuthStore();
const route = useRoute();
const router = useRouter();

const form = reactive({
    id: route.params.id ?? null,
    title: '',
    description: '',
    price: 0,
    categories: [],
    allCategories: [],
    selectedCategories: [],
    in_stock: false
});

const pluck = (arr, key) => arr.map(obj => obj[key]);

async function fetchCategories() {
    try {
        const response = await apiRequest('/api/category', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${auth.token}`
            },
        });
        if (response?.status === 200) {
            form.allCategories = response?.data?.categories;
        }
    } catch (error) {
        console.log(error.message);
    } finally {

    }
}

async function fetchProduct(id) {
    if (id === null || id === undefined) {
        return;
    }
    try {
        const response = await apiRequest('/api/product/' + id, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${auth.token}`
            },
        });
        if (response?.status === 200) {
            form.title = response?.data?.product.title;
            form.description = response?.data?.product.description;
            form.price = response?.data?.product.price;
            form.categories = response?.data?.product.categories;
            form.allCategories = response?.data?.categories;
            form.selectedCategories = pluck(form.categories, 'id');
            form.in_stock = response?.data?.product.in_stock;
        }
    } catch (error) {
        console.log(error.message);
    } finally {

    }
}

async function saveProduct() {
    try {
        let method = 'POST';
        let id = '';
        if (form.id !== null) {
            method = 'PATCH';
            id = form.id.toString();
        }
        const response = await apiRequest('/api/product/' + id, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${auth.token}`
            },
            body: JSON.stringify({
                title: form.title,
                description: form.description,
                price: form.price,
                categories: form.selectedCategories,
                in_stock: form.in_stock,
            }),
        });

        if (response?.status === 200) {
            await router.push('/');
        }
    } catch (error) {
        console.log(error.message);
    } finally {

    }
}

onMounted(() => {
    fetchProduct(route.params.id);
    fetchCategories();
})

const onSubmit = (event: Event) => {
    event.preventDefault();
    saveProduct();
}

</script>

<template>
    <h1 v-if="form.id !== null">Editing {{ form.title }}</h1>
    <h1 v-else>Creating product</h1>
    <BForm @submit="onSubmit">
        <BFormGroup
            id="input-group-1"
            label="Title:"
            label-for="input-1"
        >
            <BFormInput
                id="input-1"
                v-model="form.title"
                type="text"
                placeholder="Product Title"
                required
            />
        </BFormGroup>

        <BFormGroup
            id="input-group-2"
            label="description:"
            label-for="input-2"
        >
            <BFormTextarea
                id="input-2"
                v-model="form.description"
                placeholder="Product description"
                rows="3"
            />
        </BFormGroup>

        <BFormGroup
            id="input-group-3"
            label="Price:"
            label-for="input-3"
        >
            <BFormInput
                id="input-3"
                v-model="form.price"
                type="number"
                placeholder="Product Price"
                required
            />
        </BFormGroup>

        <BFormGroup
            id="input-group-4"
            label="Category:"
            label-for="input-4"
        >
            <BFormSelect
                id="input-4"
                v-model="form.selectedCategories"
                :options="form.allCategories"
                multiple
                :select-size="4"
                value-field="id"
                text-field="name"
            />
        </BFormGroup>

        <BFormGroup
            id="input-group-5"
            label="In stock:"
            label-for="input-5"
        >
            <BFormCheckbox
                id="input-5"
                v-model="form.in_stock"
                value="1"
                unchecked-value="0"
            >
                In stock?
            </BFormCheckbox>
        </BFormGroup>

        <BButton type="submit" variant="primary">Submit</BButton>
    </BForm>
</template>
