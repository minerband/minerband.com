import axios from 'axios';

/**
 *
 * @param name
 * @param constructorSlug
 * @return {Promise}
 */
export function fetchChipsets(name = null, constructorSlug = null) {
    return axios({
        method: 'get',
        url: '/api/chipsets',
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
export function fetchSingleChipset(slug) {
    return axios({
        method: 'get',
        url: '/api/chipsets',
        params: {
            slug,
        }
    });
}