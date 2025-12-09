<script setup>
import { useForm } from "@inertiajs/vue3";

const form = useForm({
  firstname: "",
  lastname: "",
  unitprice: 0,
  quantity: 0,
});

const submit = () => {
  form.post("/page2");
};
</script>

<template>
  <div>
    <h1>Page 1</h1>

    <form @submit.prevent="submit">
      <!-- <input v-model="form.firstname" type="text" placeholder="First Name" />
      <input v-model="form.lastname" type="text" placeholder="Last Name" /> -->

      <input v-model="form.unitprice" type="number" placeholder="Unit Price" />
      <input v-model="form.quantity" type="number" placeholder="Quantity" />
      <button type="submit">Submit</button>
    </form>
  </div>
</template>