<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use App\Models\PostBlock;
use Illuminate\Http\UploadedFile;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $posts = Post::with([
                'author',
                'category',
            ])
            ->when($request->search, function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->when($request->category, function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->when($request->status, function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(15);
    
        $categories = Category::orderBy('name')->get();
    
        return view('admin.posts.index', compact(
            'posts',
            'categories'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.posts.create', [
    
            'categories' => Category::orderBy('name')->get(),
    
            'tags' => Tag::orderBy('name')->get(),
    
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'title' => [
                'required',
                'max:255',
            ],
            
            'meta_description' => [
                'nullable',
                'string',
                'max:320',
            ],
            
            'meta_keywords' => [
                'nullable',
                'string',
                'max:1000',
            ],
        
            'excerpt' => [
                'required',
            ],
        
            'category_id' => [
                'nullable',
                'exists:categories,id',
            ],
        
            'status' => [
                'required',
                'in:draft,published',
            ],
        
            'featured' => [
                'sometimes',
                'boolean',
            ],
        
            'published_at' => [
                'nullable',
                'date',
            ],
        
            'featured_image' => [
                'nullable',
                'image',
                'max:4096',
            ],
        
            'featured_image_credit' => [
                'nullable',
                'string',
                'max:255',
            ],
            
            'featured_image_alt' => [
                'nullable',
                'string',
                'max:255',
            ],
        
            'tags' => [
                'nullable',
                'array',
            ],
        
            'tags.*' => [
                'integer',
                'exists:tags,id',
            ],
        
            'blocks' => [
                'required',
                'array',
                'min:1',
            ],
        
            'blocks.*.type' => [
                'required',
                'in:heading,paragraph,image,youtube',
            ],
            
            'blocks.*.image_alt' => [
                'nullable',
                'string',
                'max:255',
            ],
            
            'blocks.*.photo_credit' => [
                'nullable',
                'string',
                'max:255',
            ],
            
            'blocks.*.content' => [
                'nullable',
                'string',
            ],
            
            'blocks.*.image' => [
                'nullable',
                'image',
                'max:4096',
            ],
            
            
        
        ]);
        
        
        $validated['slug'] = $this->generateUniqueSlug(
            $validated['title']
        );
            
        $validated['user_id'] = Auth::id(); 
        $validated['featured'] = $request->boolean('featured');
        
        if ($request->hasFile('featured_image')) {

            $validated['featured_image'] = $this->storeBlogImage(
                $request->file('featured_image')
            );
        
        }
        
        DB::transaction(function () use (&$post, $validated, $request) {

            $post = Post::create([

                'user_id' => $validated['user_id'],
            
                'category_id' => $validated['category_id'] ?? null,
            
                'title' => $validated['title'],
            
                'slug' => $validated['slug'],
            
                'excerpt' => $validated['excerpt'] ?? null,
            
                'meta_description' => $validated['meta_description'] ?? null,
            
                'meta_keywords' => $validated['meta_keywords'] ?? null,
            
                'featured_image' => $validated['featured_image'] ?? null,
            
                'featured_image_alt' => $validated['featured_image_alt'] ?? null,
            
                'featured_image_credit' => $validated['featured_image_credit'] ?? null,
            
                'featured' => $validated['featured'],
            
                'status' => $validated['status'],
            
                'published_at' => $validated['published_at'] ?? null,
            
            ]);
        
            foreach ($request->blocks as $index => $block) {
        
                $data = [
        
                    'type' => $block['type'],
        
                    'sort_order' => $index,
        
                ];
        
                switch ($block['type']) {
        
                    case 'heading':
        
                    case 'paragraph':
        
                    case 'youtube':
        
                        $data['content'] = $block['content'] ?? null;
        
                        break;
        
                    case 'image':

                        if (
                            isset($block['image']) &&
                            $block['image'] instanceof \Illuminate\Http\UploadedFile
                        ) {
                    
                            $data['image'] = $this->storeBlogImage($block['image']);
                    
                        }
                    
                        $data['image_alt'] =
                            $block['image_alt'] ?? null;
                    
                        $data['photo_credit'] =
                            $block['photo_credit'] ?? null;
                    
                        break;
        
                }
        
                $post->blocks()->create($data);
        
            }
        
            $post->tags()->sync($request->tags ?? []);
        
        });
        
        return redirect()

            ->route('admin.posts.index')
        
            ->with('success', 'Post created successfully.');
        }
  

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post->load([
            'author',
            'category',
            'blocks',
            'tags',
        ]);
    
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    
    public function edit(Post $post)
    {
        $post->load([
            'category',
            'blocks',
            'tags',
        ]);
    
        return view('admin.posts.edit', [
    
            'post' => $post,
    
            'categories' => Category::orderBy('name')->get(),
    
            'tags' => Tag::orderBy('name')->get(),
    
        ]);
    }

    /**
 * Update the specified resource in storage.
 */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
    
            'title' => 'required|max:255',
            
            'meta_description' => 'nullable|string|max:320',

            'meta_keywords' => 'nullable|string|max:1000',
    
            'excerpt' => 'nullable',
    
            'category_id' => 'nullable|exists:categories,id',
    
            'status' => 'required|in:draft,published',
    
            'featured' => 'sometimes|boolean',
    
            'published_at' => 'nullable|date',
    
            'featured_image' => 'nullable|image|max:4096',
    
            'featured_image_credit' => 'nullable|string|max:255',
            
            'featured_image_alt' => 'nullable|string|max:255',
    
            'tags' => 'nullable|array',
    
            'tags.*' => 'integer|exists:tags,id',
    
            'blocks' => 'required|array|min:1',
    
            'blocks.*.type' => 'required|in:heading,paragraph,image,youtube',
            
            'blocks.*.image_alt' => 'nullable|string|max:255',

            'blocks.*.photo_credit' => 'nullable|string|max:255',
    
            'blocks.*.id' => 'nullable|integer',
            
            'blocks.*.content' => [
                'nullable',
                'string',
            ],
            
            'blocks.*.image' => [
                'nullable',
                'image',
                'max:4096',
            ],
    
        ]);
    
        /*
        |--------------------------------------------------------------------------
        | Generate unique slug
        |--------------------------------------------------------------------------
        */
    
        $validated['slug'] = $this->generateUniqueSlug(
            $validated['title'],
            $post
        );
    
        /*
        |--------------------------------------------------------------------------
        | Featured checkbox
        |--------------------------------------------------------------------------
        */
    
        $validated['featured'] = $request->boolean('featured');
    
        DB::transaction(function () use ($request, $validated, $post) {
    
            /*
            |--------------------------------------------------------------------------
            | Load existing blocks
            |--------------------------------------------------------------------------
            */
    
            $post->load('blocks');
    
            /*
            |--------------------------------------------------------------------------
            | Featured Image
            |--------------------------------------------------------------------------
            */
    
            if ($request->hasFile('featured_image')) {
    
                /*
                |--------------------------------------------------------------------------
                | Delete old featured image
                |--------------------------------------------------------------------------
                */
    
                if ($post->featured_image) {
    
                    Storage::disk('public')
                        ->delete($post->featured_image);
    
                }
    
                /*
                |--------------------------------------------------------------------------
                | Store new featured image
                |--------------------------------------------------------------------------
                */
    
                $validated['featured_image'] = $this->storeBlogImage(
                    $request->file('featured_image')
                );
    
            }
    
            /*
            |--------------------------------------------------------------------------
            | Update Post
            |--------------------------------------------------------------------------
            */
    
            $post->update([

                'category_id' => $validated['category_id'] ?? null,
            
                'title' => $validated['title'],
            
                'slug' => $validated['slug'],
            
                'excerpt' => $validated['excerpt'] ?? null,
            
                'meta_description' => $validated['meta_description'] ?? null,
            
                'meta_keywords' => $validated['meta_keywords'] ?? null,
            
                'featured_image' =>
                    $validated['featured_image'] ?? $post->featured_image,
            
                'featured_image_alt' =>
                    $validated['featured_image_alt']
                    ?? $post->featured_image_alt,
                
                'featured_image_credit' =>
                    $validated['featured_image_credit']
                    ?? $post->featured_image_credit,
            
                'featured' => $validated['featured'],
            
                'status' => $validated['status'],
            
                'published_at' => $validated['published_at'] ?? null,
            
            ]);
    
            /*
            |--------------------------------------------------------------------------
            | Track blocks that still exist
            |--------------------------------------------------------------------------
            */
    
            $submittedBlockIds = [];
    
            /*
            |--------------------------------------------------------------------------
            | Update / Create Blocks
            |--------------------------------------------------------------------------
            */
    
            foreach ($request->blocks as $index => $block) {
    
                /*
                |--------------------------------------------------------------------------
                | Existing block ID
                |--------------------------------------------------------------------------
                */
    
                $blockId = $block['id'] ?? null;
    
                /*
                |--------------------------------------------------------------------------
                | Find existing block belonging to this post
                |--------------------------------------------------------------------------
                */
    
                $postBlock = null;
    
                if ($blockId) {
    
                    $postBlock = $post->blocks()
                        ->where('id', $blockId)
                        ->first();
    
                }
    
                /*
                |--------------------------------------------------------------------------
                | Base block data
                |--------------------------------------------------------------------------
                */
    
                $data = [
    
                    'type' =>
                        $block['type'],
    
                    'sort_order' =>
                        $index,
    
                ];
    
                /*
                |--------------------------------------------------------------------------
                | Process Block Data
                |--------------------------------------------------------------------------
                */
                
                switch ($block['type']) {
                
                    /*
                    |--------------------------------------------------------------------------
                    | Heading / Paragraph / YouTube
                    |--------------------------------------------------------------------------
                    */
                
                    case 'heading':
                    case 'paragraph':
                    case 'youtube':
                
                        $data['content'] = $block['content'] ?? null;
                
                        /*
                        |--------------------------------------------------------------------------
                        | Clear image-specific fields if block type changed
                        |--------------------------------------------------------------------------
                        */
                
                        $data['image'] = null;
                        $data['image_alt'] = null;
                        $data['photo_credit'] = null;
                
                        break;
                
                
                    /*
                    |--------------------------------------------------------------------------
                    | Image Block
                    |--------------------------------------------------------------------------
                    */
                
                    case 'image':
                
                        /*
                        |--------------------------------------------------------------------------
                        | Keep existing image by default
                        |--------------------------------------------------------------------------
                        */
                
                        if ($postBlock && $postBlock->image) {
                
                            $data['image'] = $postBlock->image;
                
                        }
                
                        /*
                        |--------------------------------------------------------------------------
                        | Upload new image if provided
                        |--------------------------------------------------------------------------
                        */
                
                        if (
                            isset($block['image']) &&
                            $block['image'] instanceof \Illuminate\Http\UploadedFile
                        ) {
                
                            /*
                            |--------------------------------------------------------------------------
                            | Delete old image
                            |--------------------------------------------------------------------------
                            */
                
                            if ($postBlock && $postBlock->image) {
                
                                Storage::disk('public')
                                    ->delete($postBlock->image);
                
                            }
                
                            /*
                            |--------------------------------------------------------------------------
                            | Store new image
                            |--------------------------------------------------------------------------
                            */
                
                            $data['image'] = $this->storeBlogImage($block['image']);
                
                        }
                
                        /*
                        |--------------------------------------------------------------------------
                        | Image Alt Text
                        |--------------------------------------------------------------------------
                        */
                
                        $data['image_alt'] =
                            $block['image_alt'] ?? null;
                
                        /*
                        |--------------------------------------------------------------------------
                        | Photo Credit
                        |--------------------------------------------------------------------------
                        */
                
                        $data['photo_credit'] =
                            $block['photo_credit'] ?? null;
                
                        /*
                        |--------------------------------------------------------------------------
                        | Image blocks do not use content
                        |--------------------------------------------------------------------------
                        */
                
                        $data['content'] = null;
                
                        break;
                }
                /*
                |--------------------------------------------------------------------------
                | Update Existing Block
                |--------------------------------------------------------------------------
                */
    
                if ($postBlock) {
    
                    $postBlock->update($data);
    
                    $submittedBlockIds[] =
                        $postBlock->id;
    
                }
    
                /*
                |--------------------------------------------------------------------------
                | Create New Block
                |--------------------------------------------------------------------------
                */
    
                else {
    
                    $newBlock =
                        $post->blocks()->create($data);
    
                    $submittedBlockIds[] =
                        $newBlock->id;
    
                }
    
            }
    
            /*
            |--------------------------------------------------------------------------
            | Delete Blocks Removed From Editor
            |--------------------------------------------------------------------------
            */
    
            $blocksToDelete = $post->blocks()
                ->whereNotIn(
                    'id',
                    $submittedBlockIds
                )
                ->get();
    
            foreach ($blocksToDelete as $block) {
    
                /*
                |--------------------------------------------------------------------------
                | Delete image belonging to removed block
                |--------------------------------------------------------------------------
                */
    
                if ($block->image) {
    
                    Storage::disk('public')
                        ->delete($block->image);
    
                }
    
                /*
                |--------------------------------------------------------------------------
                | Delete block
                |--------------------------------------------------------------------------
                */
    
                $block->delete();
    
            }
    
            /*
            |--------------------------------------------------------------------------
            | Sync Tags
            |--------------------------------------------------------------------------
            */
    
            $post->tags()->sync(
                $request->tags ?? []
            );
    
        });
    
        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */
    
        return redirect()
            ->route('admin.posts.index')
            ->with(
                'success',
                'Post updated successfully.'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->featured_image) {
    
            Storage::disk('public')
                ->delete($post->featured_image);
    
        }
    
        
    
        $post->tags()->detach();
    
     
    
        $post->delete();
    
        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post deleted successfully.');
    }


    private function storeBlogImage(UploadedFile $image): string
    {
        $allowedExtensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            'image/bmp' => 'bmp',
            'image/x-ms-bmp' => 'bmp',
        ];

        $extension = $allowedExtensions[$image->getMimeType()] ?? null;

        if ($extension === null) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'image' => 'Upload a JPG, PNG, WebP, GIF or BMP image.',
            ]);
        }

        $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
        $name = rtrim(substr(Str::slug($originalName), 0, 160), '-') ?: 'blog-image';
        $directory = config('filesystems.blog_image_root');

        \Illuminate\Support\Facades\File::ensureDirectoryExists($directory);

        $attempt = 1;

        while (true) {
            $suffix = $attempt === 1 ? '' : '-' . $attempt;
            $filename = "{$name}{$suffix}.{$extension}";
            $path = $directory . DIRECTORY_SEPARATOR . $filename;

            // Reserve the filename so simultaneous uploads cannot overwrite it.
            $destination = @fopen($path, 'xb');

            if ($destination !== false) {
                break;
            }

            if (!file_exists($path) && !is_link($path)) {
                throw new \RuntimeException('Could not write to the blog images folder.');
            }

            $attempt++;
        }

        $source = null;
        $saved = false;

        try {
            $source = fopen($image->getPathname(), 'rb');

            if ($source === false) {
                throw new \RuntimeException('Could not read the uploaded image.');
            }

            if (stream_copy_to_stream($source, $destination) !== $image->getSize()
                || !fflush($destination)) {
                throw new \RuntimeException('Could not save the complete image.');
            }

            $saved = true;
        } finally {
            if (is_resource($source)) {
                fclose($source);
            }

            fclose($destination);

            if (!$saved) {
                \Illuminate\Support\Facades\File::delete($path);
            }
        }

        return 'images/' . $filename;
    }

    private function deleteBlogImage(?string $path): void
    {
        if (!$path) {
            return;
        }

        $delete = static function () use ($path): void {
            if (preg_match('~\Aimages/[a-z0-9-]+\.(jpg|png|webp|gif|bmp)\z~', $path)) {
                \Illuminate\Support\Facades\File::delete(
                    config('filesystems.blog_image_root')
                        . DIRECTORY_SEPARATOR
                        . basename($path)
                );

                return;
            }

            if (str_starts_with($path, 'posts/featured/')
                || str_starts_with($path, 'posts/blocks/')) {
                Storage::disk('public')->delete($path);
            }
        };

        if (DB::transactionLevel() > 0) {
            DB::afterCommit($delete);
        } else {
            $delete();
        }
    }
    
    
    
    private function generateUniqueSlug(string $title, ?Post $ignorePost = null): string
    {
        $slug = Str::slug($title);
    
        $originalSlug = $slug;
    
        $count = 2;
    
        while (
            Post::when($ignorePost, function ($query) use ($ignorePost) {
    
                    $query->where('id', '!=', $ignorePost->id);
    
                })
                ->where('slug', $slug)
                ->exists()
        ) {
    
            $slug = $originalSlug . '-' . $count;
    
            $count++;
    
        }
    
        return $slug;
    }
    
}
