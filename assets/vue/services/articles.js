import axios from 'axios';

/**
 * @return {Promise}
 */
export function fetchArticles() {
    return axios({
        method: 'get',
        url: '/api/articles',
    });
}