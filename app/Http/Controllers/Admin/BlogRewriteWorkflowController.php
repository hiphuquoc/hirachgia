<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogRewriteWorkflow;
use App\Models\SocialMediaAccount;
use App\Models\CategoryBlog;
use App\Services\BlogRewriteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

class BlogRewriteWorkflowController extends Controller
{
    protected $blogRewriteService;

    public function __construct(BlogRewriteService $blogRewriteService)
    {
        $this->blogRewriteService = $blogRewriteService;
    }

    /**
     * Danh sách workflows
     */
    public function list(Request $request)
    {
        $viewPerPage = Cookie::get('viewBlogRewriteWorkflow') ?? 20;
        $list = BlogRewriteWorkflow::with('socialMediaAccounts', 'categoryBlog')
            ->orderBy('created_at', 'DESC')
            ->paginate($viewPerPage);

        return view('admin.blog-rewrite-workflows.list', compact('list', 'viewPerPage'));
    }

    /**
     * Xem chi tiết workflow
     */
    public function view(Request $request)
    {
        $id = $request->get('id') ?? 0;
        $workflow = BlogRewriteWorkflow::with('socialMediaAccounts', 'categoryBlog', 'executions')->find($id);
        
        if (!$workflow) {
            return redirect()->route('admin.blog-rewrite-workflows.list')
                ->with('error', 'Không tìm thấy workflow!');
        }

        $categories = CategoryBlog::all();
        $allAccounts = SocialMediaAccount::where('is_active', true)->get();
        $recentExecutions = $workflow->executions()->orderBy('created_at', 'DESC')->limit(10)->get();

        return view('admin.blog-rewrite-workflows.view', compact('workflow', 'categories', 'allAccounts', 'recentExecutions'));
    }

    /**
     * Tạo mới workflow
     */
    public function create()
    {
        $categories = CategoryBlog::all();
        $accounts = SocialMediaAccount::where('is_active', true)->get();
        return view('admin.blog-rewrite-workflows.create', compact('categories', 'accounts'));
    }

    /**
     * Lưu workflow mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prompt_template' => 'required|string',
            'image_prompt_template' => 'nullable|string',
            'schedule_time' => 'required|string|regex:/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/',
            'schedule_frequency' => 'required|in:daily,weekly,monthly',
            'blog_category_id' => 'nullable|exists:category_blog,id',
            'max_blogs_per_run' => 'required|integer|min:1|max:100',
            'days_old_limit' => 'required|integer|min:1|max:365',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $settings = [
                'ai_model' => $request->get('ai_model', 'gpt-4o'),
                'temperature' => (float) $request->get('temperature', 0.7),
                'max_tokens' => (int) $request->get('max_tokens', 4000),
                'image_provider' => $request->get('image_provider', 'dalle'),
                'image_size' => $request->get('image_size', '1024x1024'),
            ];

            $workflowId = BlogRewriteWorkflow::insertItem([
                'name' => $request->get('name'),
                'description' => $request->get('description'),
                'prompt_template' => $request->get('prompt_template'),
                'image_prompt_template' => $request->get('image_prompt_template'),
                'schedule_time' => $request->get('schedule_time'),
                'schedule_frequency' => $request->get('schedule_frequency'),
                'blog_category_id' => $request->get('blog_category_id'),
                'max_blogs_per_run' => $request->get('max_blogs_per_run'),
                'days_old_limit' => $request->get('days_old_limit'),
                'rewrite_content' => $request->has('rewrite_content') ? 1 : 0,
                'generate_image' => $request->has('generate_image') ? 1 : 0,
                'post_to_social' => $request->has('post_to_social') ? 1 : 0,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'settings' => json_encode($settings),
                'created_by' => auth()->id() ?? 1,
            ]);

            // Lưu social media accounts
            if ($request->has('social_media_accounts')) {
                foreach ($request->get('social_media_accounts') as $accountData) {
                    if (!empty($accountData['account_id'])) {
                        DB::table('blog_rewrite_workflow_accounts')->insert([
                            'blog_rewrite_workflow_id' => $workflowId,
                            'social_media_account_id' => $accountData['account_id'],
                            'priority' => $accountData['priority'] ?? 0,
                            'is_active' => isset($accountData['is_active']) ? 1 : 0,
                            'custom_settings' => !empty($accountData['custom_settings']) ? json_encode($accountData['custom_settings']) : null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.blog-rewrite-workflows.view', ['id' => $workflowId])
                ->with('success', 'Tạo workflow thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("BlogRewriteWorkflowController: Lỗi tạo workflow", [
                'error' => $e->getMessage()
            ]);
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Cập nhật workflow
     */
    public function update(Request $request)
    {
        $id = $request->get('id');
        $workflow = BlogRewriteWorkflow::find($id);

        if (!$workflow) {
            return back()->with('error', 'Không tìm thấy workflow!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prompt_template' => 'required|string',
            'image_prompt_template' => 'nullable|string',
            'schedule_time' => 'required|string|regex:/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/',
            'schedule_frequency' => 'required|in:daily,weekly,monthly',
            'blog_category_id' => 'nullable|exists:category_blog,id',
            'max_blogs_per_run' => 'required|integer|min:1|max:100',
            'days_old_limit' => 'required|integer|min:1|max:365',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $settings = [
                'ai_model' => $request->get('ai_model', 'gpt-4o'),
                'temperature' => (float) $request->get('temperature', 0.7),
                'max_tokens' => (int) $request->get('max_tokens', 4000),
                'image_provider' => $request->get('image_provider', 'dalle'),
                'image_size' => $request->get('image_size', '1024x1024'),
            ];

            BlogRewriteWorkflow::updateItem($id, [
                'name' => $request->get('name'),
                'description' => $request->get('description'),
                'prompt_template' => $request->get('prompt_template'),
                'image_prompt_template' => $request->get('image_prompt_template'),
                'schedule_time' => $request->get('schedule_time'),
                'schedule_frequency' => $request->get('schedule_frequency'),
                'blog_category_id' => $request->get('blog_category_id'),
                'max_blogs_per_run' => $request->get('max_blogs_per_run'),
                'days_old_limit' => $request->get('days_old_limit'),
                'rewrite_content' => $request->has('rewrite_content') ? 1 : 0,
                'generate_image' => $request->has('generate_image') ? 1 : 0,
                'post_to_social' => $request->has('post_to_social') ? 1 : 0,
                'is_active' => $request->has('is_active') ? 1 : 0,
                'settings' => json_encode($settings),
            ]);

            // Cập nhật social media accounts
            if ($request->has('social_media_accounts')) {
                // Xóa accounts cũ không còn trong request
                $accountIds = array_filter(array_column($request->get('social_media_accounts', []), 'account_id'));
                DB::table('blog_rewrite_workflow_accounts')
                    ->where('blog_rewrite_workflow_id', $id)
                    ->whereNotIn('social_media_account_id', $accountIds)
                    ->delete();

                // Cập nhật hoặc tạo mới
                foreach ($request->get('social_media_accounts') as $accountData) {
                    if (!empty($accountData['account_id'])) {
                        DB::table('blog_rewrite_workflow_accounts')->updateOrInsert(
                            [
                                'blog_rewrite_workflow_id' => $id,
                                'social_media_account_id' => $accountData['account_id'],
                            ],
                            [
                                'priority' => $accountData['priority'] ?? 0,
                                'is_active' => isset($accountData['is_active']) ? 1 : 0,
                                'custom_settings' => !empty($accountData['custom_settings']) ? json_encode($accountData['custom_settings']) : null,
                                'updated_at' => now(),
                            ]
                        );
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.blog-rewrite-workflows.view', ['id' => $id])
                ->with('success', 'Cập nhật workflow thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("BlogRewriteWorkflowController: Lỗi cập nhật workflow", [
                'workflow_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->withInput()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Xóa workflow
     */
    public function delete(Request $request)
    {
        $id = $request->get('id');
        $workflow = BlogRewriteWorkflow::find($id);

        if (!$workflow) {
            return back()->with('error', 'Không tìm thấy workflow!');
        }

        try {
            DB::beginTransaction();
            
            // Xóa executions
            $workflow->executions()->delete();
            
            // Xóa workflow accounts
            DB::table('blog_rewrite_workflow_accounts')
                ->where('blog_rewrite_workflow_id', $id)
                ->delete();
            
            // Xóa workflow
            $workflow->delete();

            DB::commit();

            return redirect()->route('admin.blog-rewrite-workflows.list')
                ->with('success', 'Xóa workflow thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("BlogRewriteWorkflowController: Lỗi xóa workflow", [
                'workflow_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Chạy workflow thủ công
     */
    public function run(Request $request)
    {
        $id = $request->get('id');
        $workflow = BlogRewriteWorkflow::find($id);

        if (!$workflow) {
            return back()->with('error', 'Không tìm thấy workflow!');
        }

        if (!$workflow->is_active) {
            return back()->with('error', 'Workflow đang không active!');
        }

        try {
            $execution = $this->blogRewriteService->runWorkflow($workflow);
            
            return redirect()->route('admin.blog-rewrite-workflows.view', ['id' => $id])
                ->with('success', "Đã chạy workflow! Status: {$execution->status}, Đã xử lý: {$execution->blogs_processed} blog, Đăng bài: {$execution->posts_created} bài");

        } catch (\Exception $e) {
            Log::error("BlogRewriteWorkflowController: Lỗi chạy workflow", [
                'workflow_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}

