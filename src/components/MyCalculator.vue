<template>
  <div class="calculator">
    <div class="calculator-box">
      <form @submit="sendCalculation">
        <div class="calc-top">
          <input type="text" v-model="inputValue" />
        </div>
        <div class="calc-bottom">
          <div class="groups">
            <div class="group-top-left">
              <div class="group-top">
                <div class="column">
                  <input type="button" value="AC" @click="inputValue = ''" />
                </div>
                <div class="column">
                  <input
                    type="button"
                    value="DEL"
                    @click="inputValue = inputValue.toString().slice(0, -1)"
                  />
                </div>
                <div class="column">
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="%"
                  />
                </div>
              </div>
              <div class="group-left">
                <div class="column">
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="7"
                  />
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="8"
                  />
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="9"
                  />
                </div>
                <div class="column">
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="4"
                  />
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="5"
                  />
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="6"
                  />
                </div>
                <div class="column">
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="1"
                  /><CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="2"
                  /><CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="3"
                  />
                </div>
              </div>
            </div>
            <div class="group-right">
              <div class="group">
                <div class="column">
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="*"
                  />
                </div>
                <div class="column">
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="-"
                  />
                </div>
                <div class="column">
                  <CalcItem
                    :inputVal="inputValue"
                    @update="inputValue = $event"
                    value="+"
                  />
                </div>
                <div class="column">
                  <input type="submit" value="=" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import CalcItem from "./CalcItem.vue";

export default {
  components: {
    CalcItem,
  },
  data() {
    return {
      inputValue: "",
    };
  },
  methods: {
    sendCalculation(e) {
      e.preventDefault();
      const url = "http://localhost:8000/sendCalculate.php";

      axios
        .post(`${url}`, this.inputValue, {
          headers: { "Content-Type": "application/json" },
        })
        .then((success) => (this.inputValue = success.data))
        .catch((error) => console.error(error));
    },
  },
};
</script>
