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
    name: '',
    slug: '',
    parent_id: null,
    categories: [],
    selected_parent_id: null,
});

async function fetchCategory(id) {
    if (id === null || id === undefined) {
        return;
    }
    try {
        const response = await apiRequest('/api/category/' + id, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${auth.token}`
            },
        });
        if (response?.status === 200) {
            form.name = response?.data?.category.name;
            form.slug = response?.data?.category.slug;
            form.parent_id = response?.data?.category.parent_id;
            form.categories = response?.data?.categories;
        }
    } catch (error) {
        console.log(error.message);
    } finally {

    }
}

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
            form.categories = response?.data?.categories;
        }
    } catch (error) {
        console.log(error.message);
    } finally {

    }
}

async function saveCategory() {
    try {
        let method = 'POST';
        let id = '';
        if (form.id !== null) {
            method = 'PATCH';
            id = form.id.toString();
        }
        const response = await apiRequest('/api/category/' + id, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${auth.token}`
            },
            body: JSON.stringify({
                name: form.name,
                slug: form.slug,
                parent_id: form.parent_id,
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

const onSubmit = (event: Event) => {
    event.preventDefault();
    saveCategory();
}

onMounted(() => {
    fetchCategories();
    fetchCategory(route.params.id);
})

</script>

<template>

    <h1 v-if="form.id !== null">Editing {{ form.name }}</h1>
    <h1 v-else>Creating category</h1>
    <BForm @submit="onSubmit">
        <BFormGroup
            id="input-group-1"
            label="Name:"
            label-for="input-1"
        >
            <BFormInput
                id="input-1"
                v-model="form.name"
                type="text"
                placeholder="Category name"
                required
            />
        </BFormGroup>

        <BFormGroup
            id="input-group-2"
            label="Slug:"
            label-for="input-2"
        >
            <BFormTextarea
                id="input-2"
                v-model="form.slug"
                placeholder="Category slug"
                rows="3"
            />
        </BFormGroup>

        <BFormGroup
            id="input-group-3"
            label="Parent Category:"
            label-for="input-3"
        >
            <BFormSelect
                id="input-3"
                v-model="form.parent_id"
                :options="form.categories"
                :select-size="4"
                value-field="id"
                text-field="name"
            />
        </BFormGroup>

        <BButton type="submit" variant="primary">Submit</BButton>
    </BForm>

</template>
