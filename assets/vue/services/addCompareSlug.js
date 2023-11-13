export default function addCompareSlug(slug, add) {
    console.log(slug, add)
    slug.push(add);
    console.log(slug, add)
    return slug.join("-vs-");
}