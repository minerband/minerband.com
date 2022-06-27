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

/**
 *
 * @param id
 * @returns {Promise}
 */

export function fetchSingleArticle(id) {
    return axios({
        method: 'get',
        url: '/api/articles/' + id,
    });
}