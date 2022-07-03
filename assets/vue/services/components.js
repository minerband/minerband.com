import axios from 'axios';

/**
 * @param name
 * @param brandSlug
 * @param slug
 * @param chipSlug
 * @return {Promise}
 */
export function fetchComponents(name = null, brandSlug = null, slug = null, chipSlug = null) {
    return axios({
        method: 'get',
        url: '/api/components',
        params: {
            name,
            "brand.slug": brandSlug,
            slug,
            "chip.slug": chipSlug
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