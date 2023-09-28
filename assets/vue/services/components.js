import axios from 'axios';

/**
 * @param name
 * @param brandSlug
 * @param slug
 * @param chipsetSlug
 * @return {Promise}
 */
export function fetchComponents(name = null, brandSlug = null, slug = null, chipsetSlug = null) {
    return axios({
        method: 'get',
        url: '/api/components',
        params: {
            name,
            "brand.slug": brandSlug,
            slug,
            "chipset.slug": chipsetSlug
        }
    });
}

/**
 *
 * @param slug
 * @returns {Promise}
 */
export function fetchSingleComponent(slug) {
    return axios({
        method: 'get',
        url: '/api/components',
        params: {
            slug,
        }
    });
}