<template>
    <BForm v-if="show" @submit="onSubmit" @reset="onReset">
        <BFormGroup
            id="input-group-1"
            label="Login:"
            label-for="input-1"
        >
            <BFormInput
                id="input-1"
                v-model="form.email"
                type="email"
                placeholder="Enter email"
                required
            />
        </BFormGroup>

        <BFormGroup id="input-group-2" label="Password:" label-for="input-2">
            <BFormInput id="input-2" v-model="form.password" placeholder="Enter name" type="password" required />
        </BFormGroup>

        <BButton type="submit" variant="primary">Submit</BButton>
        <BButton type="reset" variant="danger">Reset</BButton>
    </BForm>
</template>

<script setup lang="ts">
import { nextTick, reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import { apiRequest } from '@/services/api';


const router = useRouter();
const auth = useAuthStore();

const message = ref('');
const loading = ref(false);

const form = reactive({
    email: '',
    password: '',
})

const show = ref(true)

async function handleLogin() {
    message.value = '';
    loading.value = true;

    try {
        const user = await apiRequest('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            credentials: 'include',
            body: JSON.stringify({
                email: form.email,
                password: form.password,
            }),
        });

        auth.setUser(user);
        await router.push('/');
    } catch (error) {
        message.value = error.message || 'Login failed';
    } finally {
        loading.value = false;
    }
}

const onSubmit = (event: Event) => {
    event.preventDefault()
    handleLogin();
    //alert(JSON.stringify(form))
}

const onReset = (event: Event) => {
    event.preventDefault()
    form.email = ''
    form.password = ''
    show.value = false
    nextTick(() => {
        show.value = true
    })
}

</script>
