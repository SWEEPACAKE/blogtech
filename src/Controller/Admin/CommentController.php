<?php

namespace App\Controller\Admin;

use App\Entity\Comment;
use App\Form\CommentType;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/comment')]
final class CommentController extends AbstractController
{
    #[Route(name: 'app_admin_comment_index', methods: ['GET'])]
    public function index(CommentRepository $commentRepository): Response
    {
        return $this->render('admin/comment/index.html.twig', [
            'comments' => $commentRepository->findAll(),
        ]);
    }

    #[Route('/{id}/toggle-status', name: 'admin_comment_toggle_status', methods: ['PATCH'])]
    public function toggleStatus(Comment $comment, EntityManagerInterface $em): JsonResponse
    {
        // Cette route n'est appelée que par le controller toggle-status, et elle définit que le booléen "approved" prend la valeur contraire
        // De sa valeur actuelle.
        $comment->setApproved(!$comment->isApproved());
        $em->flush();

        return $this->json([
            'success' => true,
            'approved' => $comment->isApproved(),
        ]);
    }

}
