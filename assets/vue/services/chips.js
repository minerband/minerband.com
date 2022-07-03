import axios from 'axios';

/**
 *
 * @param name
 * @param constructorSlug
 * @return {Promise}
 */
export function fetchChips(name = null, constructorSlug = null) {
    return axios({
        method: 'get',
        url: '/api/chips',
        params: {
            name,
            "constructor.slug": constructorSlug,
        }
    });
}

/**
 *
 * @param slug
 * @returns {Promise}
 */
export function fetchSingleChip(slug) {
    return axios({
        method: 'get',
        url: '/api/chips',
        params: {
            slug,
        }
    });
}