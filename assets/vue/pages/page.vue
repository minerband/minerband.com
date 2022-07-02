<template>
  <div>
    <error
        v-if="!loading && post.length === 0"
    />
    <loading
        v-if="loading"
    />
    <div
        v-if="!loading && post.length !== 0"
        class="space-y-24 py-24"
    >
      <div class="container px-4 mx-auto space-y-16 pt-12">
        <div class="relative w-full">
       <span
           class="top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-gray-900 opacity-30 font-grandis-bold lowercase text-center w-full hidden md:block lg:text-9xl text-8xl font-bold leading-tight absolute">
          page</span>

          <h1 class="text-white font-grandis capitalize text-center w-full text-3xl md:text-5xl font-bold leading-tight relative z-10">
          <span
              class="break-all text-transparent bg-clip-text bg-gradient-to-br from-blue-400 to-indigo-600 font-grandis-bold">CGU/CGV</span>
          </h1>
        </div>

        <div class="antialiased text-summary text-slate-400">
          <div class="max-w-8xl mx-auto">
            <div class="col-span-2 w-full mx-auto space-y-4" id="content">

              <p class="md:text-justify text-left text-xl">
                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                Alias aliquam, atque, corporis cupiditate dolore doloribus facilis fugiat illo impedit ipsa, minus
                molestias nisi optio quas similique vel veniam veritatis. Assumenda, aut cupiditate eligendi enim fuga
                iste nihil obcaecati?
                Architecto deserunt ea id nam natus quis repellendus saepe vitae. Adipisci aliquid, aperiam assumenda,
                consequatur cumque doloremque doloribus enim et eveniet harum illum laudantium magni, molestias odit
                officiis optio perspiciatis porro quaerat quasi quo quod repellendus reprehenderit sapiente sequi
                suscipit ullam unde. Assumenda commodi dolor earum eveniet exercitationem illo illum perspiciatis
                quisquam quo sed, suscipit ut. Amet aspernatur commodi culpa iste labore laudantium nemo, nihil,
                nostrum, omnis quae sit voluptate voluptates voluptatibus! Aspernatur cumque distinctio eos facere
                repellendus. Accusamus, error explicabo in ipsam iure laboriosam laborum molestiae odit officiis
                pariatur perspiciatis ratione recusandae saepe sapiente suscipit ullam vel veniam veritatis vero
                voluptates. Accusantium architecto asperiores blanditiis dignissimos est. Accusantium aperiam at ipsam
                magni nam neque nesciunt numquam similique! Amet aperiam aut consectetur cumque dolorem dolores
                dolorum eaque eos est eum facere fuga fugit in ipsa ipsum laboriosam laborum laudantium mollitia natus
                necessitatibus neque nesciunt non, nulla obcaecati placeat quia quod reiciendis sequi soluta
                temporibus tenetur totam velit, voluptatum. Dolorem doloribus expedita facere, nam natus obcaecati
                quaerat rem vitae? Accusantium aliquam blanditiis, debitis dicta dignissimos et id incidunt iste
                itaque magnam molestiae mollitia neque nesciunt non quasi quis quo repellat sapiente, sequi soluta
                temporibus veniam voluptate. Cum eos id iusto laborum magni molestiae perferendis. Ad adipisci aperiam
                consectetur corporis cum cupiditate deleniti dignissimos eaque eius exercitationem ipsam iusto maxime
                modi, natus non odio omnis quae qui quia, repudiandae sed ut velit voluptas. Accusantium aut ducimus
                eius eos expedita illo perspiciatis sed sequi sit tempore? Accusamus accusantium adipisci beatae
                dignissimos error eveniet, facilis, libero necessitatibus pariatur qui repellat sed ullam! Animi eum,
                id molestiae pariatur perferendis quis repudiandae saepe voluptate? Assumenda ea facere laborum
                maxime, obcaecati praesentium quia repudiandae! Aspernatur culpa fugit neque rem vel voluptas,
                voluptate? Expedita nesciunt quia quidem quo sapiente, tenetur veritatis! Amet, atque dolor fugiat
                libero minus quia quo repellat rerum soluta temporibus. Ab atque, deleniti distinctio, dolorem dolores
                eveniet hic incidunt, libero maxime quam rerum sit tenetur voluptatum! Aliquam aspernatur autem beatae
                dignissimos eligendi est et expedita fugiat harum impedit incidunt, ipsum itaque iusto, laborum
                maiores modi necessitatibus nemo nesciunt nisi optio quidem repudiandae tempore temporibus, unde
                veritatis? Aperiam aspernatur atque, autem consectetur corporis eaque, ex ipsum laudantium minima
                minus odit officia praesentium quisquam recusandae repellat reprehenderit sapiente sit tenetur
                veritatis voluptate! Ab, aliquid aut commodi debitis deserunt doloremque eaque eius, eum fugit impedit
                iste iure labore minima nam nobis nulla odio officia perferendis possimus quas quos repellat
                voluptatem! Ad aliquid optio rerum soluta. Autem eligendi incidunt ipsum nesciunt non odio quibusdam
                quod ut vitae voluptatem? Assumenda commodi delectus dolor dolores ducimus exercitationem, itaque
                temporibus! Architecto autem earum minima nesciunt optio quos veritatis! Adipisci animi atque
                consequatur doloremque dolorum ea error esse itaque praesentium quam quas qui reprehenderit, suscipit
                vel veritatis! Consequatur, cupiditate eveniet fugit iste odit quibusdam?
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {fetchSinglePage} from "@/vue/services/pages";
import error from "@/vue/pages/error";
import loading from "@/vue/components/loading";

export default {
  name: "page",
  components: {
    error,
    loading,
  },
  data() {
    return {
      post: [],
      loading: true,
    }
  },
  created() {
    this.loadSinglePage();
  },
  methods: {
    async loadSinglePage() {
      this.loading = true;
      let response;
      try {
        response = await fetchSinglePage(this.$route.params.slug);
        this.loading = false;
      } catch (e) {
        this.loading = false;
        return;
      }
      if (response.data["hydra:totalItems"] !== 0) {
        this.post = response.data["hydra:member"][0];
      }
    },
  },
}
</script>

<style scoped>

</style>