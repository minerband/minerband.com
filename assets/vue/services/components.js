import axios from 'axios';

/**
 * @param name
 * @param brandSlug
 * @param slug
 * @return {Promise}
 */
export function fetchComponents(name = null, brandSlug = null, slug = null) {
    return axios({
        method: 'get',
        url: '/api/components',
        params: {
            name,
            "brand.slug": brandSlug,
            slug
        }
    });
}

/**
 *
 * @param name
 * @returns {Promise}
 */
export function fetchSingleComponent(name) {
    return axios({
        method: 'get',
        url: '/api/components',
        params: {
            name,
        }
    });
}