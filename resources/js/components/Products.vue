<script>
import {reactive, ref} from "vue";
import { useAuthStore } from '@/stores/auth';
import {apiRequest} from "@/services/api.js";
import {useRouter} from "vue-router";

const loading = ref(false);

export default {
    name: "Products",
    data() {
        return {
            products: [],
            pagination: {},
            filters: reactive({
                category: null,
                in_stock: null
            }),
            categories: [],
            totals: {
                price: 0,
                count: 0
            }
        }
    },
    created() {
        this.fetchProducts();
        this.fetchCategories();
    },
    methods: {
        async fetchProducts(page) {
            loading.value = true;
            const auth = useAuthStore();
            let queryString = new URLSearchParams(this.filters).toString();
            try {
                const products = await apiRequest('/api/product?page=' + page + '&' + queryString, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${auth.token}`
                    },
                    credentials: 'include',
                });
                this.products = products?.data?.products?.data;
                this.totals.price = products?.data?.totals[0].totalPrice;
                this.totals.count = products?.data?.totals[0].totalCount;
                this.pagination = products?.data?.products?.links;
            } catch (error) {

            } finally {
                loading.value = false;
            }
        },
        async deleteProduct(id) {
            const auth = useAuthStore();
            const router = useRouter();
            try {
                const result = await apiRequest('/api/product/' + id, {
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
                loading.value = false;
            }
        },
        async fetchCategories() {
            const auth = useAuthStore();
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
                    this.categories = response?.data?.categories;
                }
            } catch (error) {
                console.log(error.message);
            } finally {

            }
        }
    }
}
</script>

<template>

    <h3>
        Filters
    </h3>
    <BForm @submit.prevent="fetchProducts()" style="margin-bottom: 2rem">
        <BFormGroup
            id="input-group-1"
            label="Category:"
            label-for="input-1"
            style="margin-bottom: 1rem"
        >
            <BFormSelect
                id="input-1"
                v-model="filters.category"
                :options="categories"
                :select-size="4"
                value-field="id"
                text-field="name"
            />
        </BFormGroup>
        <BFormGroup
            id="input-group-2"
            label="In stock:"
            label-for="input-2"
            style="margin-bottom: 1rem"
        >
            <BFormCheckbox
                id="input-2"
                v-model="filters.in_stock"
                value="1"
                unchecked-value="0"
            >
                In stock?
            </BFormCheckbox>
        </BFormGroup>
        <BButton type="submit" variant="primary">Apply</BButton>
    </BForm>

    <div class="totals" style="margin-bottom: 2rem; margin-top: 2rem;">
        <BBadge>Total products count: {{ totals.count }}</BBadge> | <BBadge>Total products price: {{ totals.price }}</BBadge>
    </div>

    <BRow>
        <BCol cols="4" class="product-card" v-for="(product) in products" v-bind:key="product.id">
            <BCard
                img-src=""
                img-top
                tag="product"
                style="max-width: 20rem; margin-bottom: 2rem;"
            >
                <BCardTitle>{{ product.title }}</BCardTitle>
                <BCardText>
                    <p class="card-text">
                        {{product.description.substring(0,100)}}
                        <span v-if="product.description.length>=100">...</span>
                    </p>
                    <p class="card-text">
                        <BBadge>Price: {{product.price}}</BBadge>
                    </p>
                </BCardText>
                <BButton
                    v-bind:href="'/product/edit/' + product.id"
                    variant="primary"
                >To Product</BButton>
                <BButton
                    variant="secondary"
                    @click="deleteProduct(product.id)"
                >Delete</BButton>
            </BCard>
        </BCol>
    </BRow>

    <div class="product-pagination">
        <BButton
            v-for="link in pagination"
            @click="fetchProducts(link.page)"
            style="margin-right: 1rem;"
            variant="primary"
        >{{ link.label }} <span v-if="link.active===true">(current)</span>
        </BButton>
    </div>

</template>
