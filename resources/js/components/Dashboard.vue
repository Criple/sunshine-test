<template>
    <div style="margin-bottom: 2rem">
        <BButton @click="addProduct" variant="primary" style="margin-right: 1rem">Add Product</BButton>
        <BButton @click="toCategories" variant="primary">Categories</BButton>
    </div>
    <products></products>
    <logout></logout>
</template>

<script setup>
import {onMounted, ref} from 'vue'
import {apiRequest} from "@/services/api.js";
import Logout from "@/components/Logout.vue";
import Products from "@/components/Products.vue";
import {useAuthStore} from "@/stores/auth.js";
import {useRouter} from "vue-router";

const router = useRouter();
const loading = ref(false);
const auth = useAuthStore();

async function getProducts() {
    loading.value = true;
    try {
        const products = await apiRequest('/api/product', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'Authorization': `Bearer ${auth.token}`
            },
            credentials: 'include',
        });
        console.log(products);
    } catch (error) {

    } finally {
        loading.value = false;
    }
}

async function addProduct() {
    await router.push("/product/add");
}

async function toCategories() {
    await router.push("/categories");
}

onMounted(() => {
    //getProducts()
})

</script>

<style scoped>
.dashboard-container {
    max-width: 600px;
    margin: 2rem auto;
    text-align: center;
}
</style>
