<script setup>
</script>

<template>
    <div class="page-container">
        <h1 class="marronf font-seasons">Incidents Prioritaires :</h1>
    <div>
    <div class="carre-marronc">
        <h2 class="font-serif blanc">Premier incident :</h2>
        <h3 class="font-serif blanc">titre incidents 1 (n vote(s))</h3>

        <h2 class="font-serif blanc">Deuxième incident :</h2>
        <h3 class=" font-serif blanc">titre incidents 2 (m vote(s))</h3>

        <h2 class="font-serif blanc">Troisième incident :</h2>
        <h3 class="font-serif blanc">titre incidents 3 (l vote(s))</h3>
        <button class="marronf font-serif">Voir tous</button>
    </div>
    </div>
    </div>
</template>

<style scoped>
button {
  width: fit-content;
  background: none;
  border: none;
  color:#fffbf3;
  cursor: pointer;
  font-size: 1.2rem;
  margin-top: 8%;
  background-color: #963;
  border-radius: 15px;
  padding: 1%;
  align-self: center;
}

button:hover {
  text-decoration: underline;

}

.carre-marronc {
  display: flex;
  flex-direction: column;
  width: 35rem;
  height: 18rem;
  background-color: #D4B291; 
  border-radius: 30px;
  margin: 4% 0% 0% 0%;
  padding: 1rem;
}

h1{
    font-weight: normal;
    font-size: 1.9rem;
    margin-top: 5%;
    margin-bottom: 0%;  
}

h2 {
    font-weight: normal;
    font-size: 1.5rem;
    margin: 0;
}

h3 {
    font-weight: normal;
    font-size: 1rem;
    margin: 0.5rem 0 0 0;
}

@media (max-width: 768px) {
  h1 {
    text-align: center;
  }

  .page-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0 1rem;
  }

  .carre-marronc {
    width: 100%; 
    max-width: 35rem;
    height: auto;
    min-height: 18rem; 
    padding: 2rem 1.5rem;
    box-sizing: border-box;
  }

  h2 {
    font-size: 1.3rem;
    margin-top: 1rem;
  }

  button {
    padding: 3% 8%;
    margin-bottom: 1rem;
  }
}
</style>