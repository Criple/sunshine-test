<script  setup lang="ts">
import {onMounted, reactive, ref} from 'vue';
import {useAuthStore} from '@/stores/auth';
import {useRouter} from 'vue-router';
import {apiRequest} from "@/services/api.js";

const auth = useAuthStore();
const router = useRouter();

const categories = ref([]);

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
            categories.value = response?.data?.categories;
        }
    } catch (error) {
        console.log(error.message);
    } finally {

    }
}

async function showCategory(id) {
    await router.push('/categories/edit/' + id);
}

async function addCategory() {
    await router.push("/categories/add");
}

async function deleteCategory(id) {
    try {
        const result = await apiRequest('/api/category/' + id, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${auth.token}`
            },
            credentials: 'include',
        });
        await router.push('/');
    } catch (error) {

    } finally {

    }
}


onMounted(() => {
    fetchCategories();
})

</script>

<template>
    <div style="margin-bottom: 2rem">
        <BButton @click="addCategory" variant="primary" style="margin-right: 1rem">Add Category</BButton>
    </div>
    <BListGroup>
        <BListGroupItem v-for="category in categories" @click="showCategory(category.id)" button variant="primary">
            {{ category.name }}
            <BButton
                variant="secondary"
                @click="deleteCategory(category.id)"
            >Delete</BButton>
        </BListGroupItem>
    </BListGroup>
</template>
