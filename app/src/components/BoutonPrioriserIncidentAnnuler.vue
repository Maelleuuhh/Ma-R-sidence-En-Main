<template>
  <div class="container-action">
    <button class="font-serif btn-ajouter">Ne plus prioriser cet incident</button>
  </div>
</template>

<style scoped>
.container-action {
  display: flex; 
  justify-content: flex-end;
}

.btn-ajouter {
  background-color: #ff3131;
  color: #fffbf3;
  border: none;
  border-radius: 25px;
  padding: 4%;
  font-size: 0.9rem;
  cursor: pointer;
  white-space: nowrap;
}

.btn-ajouter:hover {
  text-decoration: underline;
}
</style>