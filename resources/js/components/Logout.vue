<template>
    <BButton
        @click="handleLogout"
        :disabled="loading"
        variant="primary"
    >{{ loading ? 'Logging out...' : 'Logout' }}</BButton>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

const router = useRouter();
const auth = useAuthStore();

const loading = ref(false);

async function handleLogout() {
    loading.value = true;
    try {
        await auth.logout();
        router.push('/login');
    } catch (error) {
        alert('Logout failed.');
    } finally {
        loading.value = false;
    }
}
</script>

<style scoped>
button {
    padding: 0.6rem 1.2rem;
    font-size: 1rem;
    cursor: pointer;
    margin-top: 1rem;
}
</style>
