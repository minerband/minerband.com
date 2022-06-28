import axios from 'axios';

/**
 * @returns {Promise}
 */
export function fetchBenchmarks(username = "") {
    return axios({
        method: 'get',
        url: '/api/benchmarks',
        params: {
            "user.username": username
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