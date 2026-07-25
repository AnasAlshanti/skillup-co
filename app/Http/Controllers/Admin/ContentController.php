<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Review;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContentController extends Controller
{
    // FAQs --------------------------------------------------------------

    public function faqs()
    {
        return view('admin.faqs', ['faqs' => Faq::orderBy('sort_order')->get()]);
    }

    public function storeFaq(Request $request)
    {
        $data = $request->validate([
            'question_ar' => ['required', 'string'],
            'question_en' => ['required', 'string'],
            'answer_ar' => ['required', 'string'],
            'answer_en' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['is_active'] = true;

        Faq::create($data);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function updateFaq(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'question_ar' => ['required', 'string'],
            'question_en' => ['required', 'string'],
            'answer_ar' => ['required', 'string'],
            'answer_en' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        $faq->update($data);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function destroyFaq(Faq $faq)
    {
        $faq->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    // Testimonials ------------------------------------------------------

    public function testimonials()
    {
        return view('admin.testimonials', ['testimonials' => Testimonial::orderBy('sort_order')->get()]);
    }

    public function storeTestimonial(Request $request)
    {
        Testimonial::create($this->testimonialData($request));

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function updateTestimonial(Request $request, Testimonial $testimonial)
    {
        $testimonial->update($this->testimonialData($request));

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    protected function testimonialData(Request $request): array
    {
        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'role_ar' => ['nullable', 'string', 'max:100'],
            'role_en' => ['nullable', 'string', 'max:100'],
            'content_ar' => ['required', 'string'],
            'content_en' => ['required', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }

    // Posts -------------------------------------------------------------

    public function posts()
    {
        return view('admin.posts.index', ['posts' => Post::latest()->paginate(12)]);
    }

    public function createPost()
    {
        return view('admin.posts.form', ['post' => null]);
    }

    public function storePost(Request $request)
    {
        $data = $this->postData($request);
        $data['slug'] = Str::slug($data['title_en']) . '-' . uniqid();
        $data['user_id'] = $request->user()->id;

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', __('ui.saved_successfully'));
    }

    public function editPost(Post $post)
    {
        return view('admin.posts.form', compact('post'));
    }

    public function updatePost(Request $request, Post $post)
    {
        $post->update($this->postData($request));

        return redirect()->route('admin.posts.index')->with('success', __('ui.saved_successfully'));
    }

    public function destroyPost(Post $post)
    {
        $post->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    protected function postData(Request $request): array
    {
        $data = $request->validate([
            'title_ar' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'body_ar' => ['nullable', 'string'],
            'body_en' => ['nullable', 'string'],
        ]);
        $data['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('image')) {
            $request->validate(['image' => ['image', 'max:4096']]);
            $file = $request->file('image');
            $name = uniqid('post_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/posts'), $name);
            $data['image'] = 'uploads/posts/' . $name;
        }

        return $data;
    }

    // Reviews -----------------------------------------------------------

    public function reviews()
    {
        return view('admin.reviews', [
            'reviews' => Review::with(['user', 'course'])->latest()->paginate(15),
        ]);
    }

    public function approveReview(Review $review)
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function destroyReview(Review $review)
    {
        $review->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    // Contact messages --------------------------------------------------

    public function messages()
    {
        return view('admin.messages', [
            'messages' => ContactMessage::latest()->paginate(15),
        ]);
    }

    public function markMessageRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);

        return back();
    }

    public function destroyMessage(ContactMessage $message)
    {
        $message->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }
}
