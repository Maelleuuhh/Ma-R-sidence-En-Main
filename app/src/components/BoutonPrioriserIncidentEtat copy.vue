<template>
  <div class="container-action">
    <button class="font-serif btn-ajouter">Vous avez prioriser cet incident</button>
  </div>
</template>

<style scoped>
.container-action {
  display: flex; 
  justify-content: flex-end;
}

.btn-ajouter {
  background-color: #00bf63;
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