<template>
  <input
    type="button"
    :value="value"
    @click="$emit('update', inputVal + $event.target.value)"
  />
</template>

<script>
export default {
  props: ["inputVal", "value"],
};
</script>
