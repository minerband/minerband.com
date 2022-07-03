import axios from 'axios';

/**
 *
 * @param username
 * @param componentSlug
 * @returns {Promise}
 */
export function fetchBenchmarks(username = null, componentSlug = null) {
    return axios({
        method: 'get',
        url: '/api/benchmarks',
        params: {
            "user.username": username,
            "component.slug[]": componentSlug,
        }
    });
}

/**
 * @param id
 * @returns {Promise}
 */
export function fetchSingleBenchmark(id) {
    return axios({
        method: 'get',
        url: '/api/benchmarks/' + id,
    });
}