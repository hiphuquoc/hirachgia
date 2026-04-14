<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Workflow;
use App\Models\WorkflowSource;
use App\Models\WorkflowExecution;
use App\Models\CategoryBlog;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

class WorkflowController extends Controller
{
    protected $workflowService;

    public function __construct(WorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    /**
     * Danh sách workflows
     */
    public function list(Request $request)
    {
        $viewPerPage = Cookie::get('viewWorkflow') ?? 20;
        $list = Workflow::with('sources', 'categoryBlog')
            ->orderBy('created_at', 'DESC')
            ->paginate($viewPerPage);

        return view('admin.workflows.list', compact('list', 'viewPerPage'));
    }

    /**
     * Xem chi tiết workflow
     */
    public function view(Request $request)
    {
        $id = $request->get('id') ?? 0;
        $workflow = Workflow::with('sources', 'categoryBlog', 'executions')->find($id);
        
        if (!$workflow) {
            return redirect()->route('admin.workflows.list')
                ->with('error', 'Không tìm thấy workflow!');
        }

        $categories = CategoryBlog::all();
        $recentExecutions = $workflow->executions()->orderBy('created_at', 'DESC')->limit(10)->get();

        return view('admin.workflows.view', compact('workflow', 'categories', 'recentExecutions'));
    }

    /**
     * Tạo mới workflow
     */
    public function create()
    {
        $categories = CategoryBlog::all();
        return view('admin.workflows.create', compact('categories'));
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
            'category_blog_id' => 'nullable|exists:category_blog,id',
            'max_articles_per_run' => 'required|integer|min:1|max:100',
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

            $workflowId = Workflow::insertItem([
                'name' => $request->get('name'),
                'description' => $request->get('description'),
                'prompt_template' => $request->get('prompt_template'),
                'image_prompt_template' => $request->get('image_prompt_template'),
                'schedule_time' => $request->get('schedule_time'),
                'schedule_frequency' => $request->get('schedule_frequency'),
                'category_blog_id' => $request->get('category_blog_id'),
                'max_articles_per_run' => $request->get('max_articles_per_run'),
                'is_active' => $request->has('is_active') ? 1 : 0,
                'settings' => json_encode($settings),
                'created_by' => auth()->id() ?? 1,
            ]);

            // Lưu sources nếu có
            if ($request->has('sources')) {
                foreach ($request->get('sources') as $sourceData) {
                    if (!empty($sourceData['url'])) {
                        WorkflowSource::insertItem([
                            'workflow_id' => $workflowId,
                            'name' => $sourceData['name'] ?? 'Nguồn mới',
                            'url' => $sourceData['url'],
                            'type' => $sourceData['type'] ?? 'rss',
                            'selector' => $sourceData['selector'] ?? null,
                            'priority' => $sourceData['priority'] ?? 0,
                            'is_active' => isset($sourceData['is_active']) ? 1 : 0,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.workflows.view', ['id' => $workflowId])
                ->with('success', 'Tạo workflow thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("WorkflowController: Lỗi tạo workflow", [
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
        $workflow = Workflow::find($id);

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
            'category_blog_id' => 'nullable|exists:category_blog,id',
            'max_articles_per_run' => 'required|integer|min:1|max:100',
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

            Workflow::updateItem($id, [
                'name' => $request->get('name'),
                'description' => $request->get('description'),
                'prompt_template' => $request->get('prompt_template'),
                'image_prompt_template' => $request->get('image_prompt_template'),
                'schedule_time' => $request->get('schedule_time'),
                'schedule_frequency' => $request->get('schedule_frequency'),
                'category_blog_id' => $request->get('category_blog_id'),
                'max_articles_per_run' => $request->get('max_articles_per_run'),
                'is_active' => $request->has('is_active') ? 1 : 0,
                'settings' => json_encode($settings),
            ]);

            // Cập nhật sources
            if ($request->has('sources')) {
                // Xóa sources cũ không còn trong request
                $sourceIds = array_filter(array_column($request->get('sources', []), 'id'));
                WorkflowSource::where('workflow_id', $id)
                    ->whereNotIn('id', $sourceIds)
                    ->delete();

                // Cập nhật hoặc tạo mới sources
                foreach ($request->get('sources') as $sourceData) {
                    if (!empty($sourceData['url'])) {
                        if (!empty($sourceData['id'])) {
                            // Update
                            WorkflowSource::updateItem($sourceData['id'], [
                                'name' => $sourceData['name'] ?? 'Nguồn mới',
                                'url' => $sourceData['url'],
                                'type' => $sourceData['type'] ?? 'rss',
                                'selector' => $sourceData['selector'] ?? null,
                                'priority' => $sourceData['priority'] ?? 0,
                                'is_active' => isset($sourceData['is_active']) ? 1 : 0,
                            ]);
                        } else {
                            // Create
                            WorkflowSource::insertItem([
                                'workflow_id' => $id,
                                'name' => $sourceData['name'] ?? 'Nguồn mới',
                                'url' => $sourceData['url'],
                                'type' => $sourceData['type'] ?? 'rss',
                                'selector' => $sourceData['selector'] ?? null,
                                'priority' => $sourceData['priority'] ?? 0,
                                'is_active' => isset($sourceData['is_active']) ? 1 : 0,
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.workflows.view', ['id' => $id])
                ->with('success', 'Cập nhật workflow thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("WorkflowController: Lỗi cập nhật workflow", [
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
        $workflow = Workflow::find($id);

        if (!$workflow) {
            return back()->with('error', 'Không tìm thấy workflow!');
        }

        try {
            DB::beginTransaction();
            
            // Xóa sources
            $workflow->sources()->delete();
            
            // Xóa executions
            $workflow->executions()->delete();
            
            // Xóa workflow
            $workflow->delete();

            DB::commit();

            return redirect()->route('admin.workflows.list')
                ->with('success', 'Xóa workflow thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("WorkflowController: Lỗi xóa workflow", [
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
        $workflow = Workflow::find($id);

        if (!$workflow) {
            return back()->with('error', 'Không tìm thấy workflow!');
        }

        if (!$workflow->is_active) {
            return back()->with('error', 'Workflow đang không active!');
        }

        try {
            $execution = $this->workflowService->runWorkflow($workflow);
            
            return redirect()->route('admin.workflows.view', ['id' => $id])
                ->with('success', "Đã chạy workflow! Status: {$execution->status}, Đã tạo: {$execution->articles_created} bài");

        } catch (\Exception $e) {
            Log::error("WorkflowController: Lỗi chạy workflow", [
                'workflow_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}

