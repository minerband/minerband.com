<?php

namespace App\Controller;

use App\Entity\BlogArticle;
use App\Form\BlogArticleType;
use App\Repository\BlogArticleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/admin/blog/article")
 */
class AdminBlogArticleController extends AbstractController
{
    /**
     * @Route("/", name="app_admin_blog_article_index", methods={"GET"})
     */
    public function index(BlogArticleRepository $blogArticleRepository): Response
    {
        return $this->render('admin_blog_article/index.html.twig', [
            'blog_articles' => $blogArticleRepository->findAll(),
        ]);
    }

    /**
     * @Route("/new", name="app_admin_blog_article_new", methods={"GET", "POST"})
     */
    public function new(Request $request, BlogArticleRepository $blogArticleRepository): Response
    {
        $blogArticle = new BlogArticle();
        $form = $this->createForm(BlogArticleType::class, $blogArticle);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $blogArticleRepository->add($blogArticle, true);

            return $this->redirectToRoute('app_admin_blog_article_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('admin_blog_article/new.html.twig', [
            'blog_article' => $blogArticle,
            'form' => $form,
        ]);
    }

    /**
     * @Route("/{id}", name="app_admin_blog_article_show", methods={"GET"})
     */
    public function show(BlogArticle $blogArticle): Response
    {
        return $this->render('admin_blog_article/show.html.twig', [
            'blog_article' => $blogArticle,
        ]);
    }

    /**
     * @Route("/{id}/edit", name="app_admin_blog_article_edit", methods={"GET", "POST"})
     */
    public function edit(Request $request, BlogArticle $blogArticle, BlogArticleRepository $blogArticleRepository): Response
    {
        $form = $this->createForm(BlogArticleType::class, $blogArticle);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $blogArticleRepository->add($blogArticle, true);

            return $this->redirectToRoute('app_admin_blog_article_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->renderForm('admin_blog_article/edit.html.twig', [
            'blog_article' => $blogArticle,
            'form' => $form,
        ]);
    }

    /**
     * @Route("/{id}", name="app_admin_blog_article_delete", methods={"POST"})
     */
    public function delete(Request $request, BlogArticle $blogArticle, BlogArticleRepository $blogArticleRepository): Response
    {
        if ($this->isCsrfTokenValid('delete'.$blogArticle->getId(), $request->request->get('_token'))) {
            $blogArticleRepository->remove($blogArticle, true);
        }

        return $this->redirectToRoute('app_admin_blog_article_index', [], Response::HTTP_SEE_OTHER);
    }
}
