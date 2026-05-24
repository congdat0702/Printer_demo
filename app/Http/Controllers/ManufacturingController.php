<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingStep;
use App\Models\ProductStepLink;
use App\Models\WarehouseProduct;
use App\Models\WorkflowTemplate;
use App\Models\WorkflowStep;
use App\Models\StepOutput;
use Illuminate\Http\Request;

class ManufacturingController extends Controller
{
    // ─────────────────────────────────────────
    //  GLOBAL STEP LIBRARY (manufacturing_steps)
    // ─────────────────────────────────────────
    public function indexSteps()
    {
        return response()->json(ManufacturingStep::orderBy('order')->get());
    }

    public function storeStep(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string',
            'order'        => 'required|integer|min:0',
            'description'  => 'nullable|string',
            'settings_json'=> 'nullable|array',
            'duration'     => 'nullable|integer|min:0',
            'labor_cost'   => 'nullable|numeric|min:0',
            'machine_name' => 'nullable|string',
        ]);
        $step = ManufacturingStep::create($data);
        return response()->json(['message' => 'Step created', 'step' => $step]);
    }

    public function updateStep(Request $request, $id)
    {
        $step = ManufacturingStep::findOrFail($id);
        $data = $request->validate([
            'name'         => 'sometimes|string',
            'order'        => 'sometimes|integer|min:0',
            'description'  => 'nullable|string',
            'settings_json'=> 'nullable|array',
            'duration'     => 'nullable|integer|min:0',
            'labor_cost'   => 'nullable|numeric|min:0',
            'machine_name' => 'nullable|string',
        ]);
        $step->update($data);
        return response()->json(['message' => 'Step updated', 'step' => $step]);
    }

    public function deleteStep($id)
    {
        ManufacturingStep::destroy($id);
        return response()->json(['message' => 'Step deleted']);
    }

    // ─────────────────────────────────────────
    //  WORKFLOW TEMPLATES
    // ─────────────────────────────────────────
    public function indexTemplates()
    {
        $templates = WorkflowTemplate::with(['product', 'steps.outputs.product', 'steps.bomItems.component'])->get();
        return response()->json($templates);
    }

    public function storeTemplate(Request $request)
    {
        $data = $request->validate([
            'product_id'  => 'required|integer',
            'name'        => 'required|string',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:draft,active,archived',
        ]);
        $template = WorkflowTemplate::create($data);
        return response()->json(['message' => 'Template created', 'template' => $template]);
    }

    public function updateTemplate(Request $request, $id)
    {
        $template = WorkflowTemplate::findOrFail($id);
        $data = $request->validate([
            'name'        => 'sometimes|string',
            'product_id'  => 'nullable|exists:tenant.warehouse_products,id',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:draft,active,archived',
        ]);
        $template->update($data);
        return response()->json(['message' => 'Template updated', 'template' => $template->load('product')]);
    }

    public function deleteTemplate($id)
    {
        WorkflowTemplate::destroy($id);
        return response()->json(['message' => 'Template deleted']);
    }

    // ─────────────────────────────────────────
    //  WORKFLOW STEPS (inside a template)
    // ─────────────────────────────────────────
    public function indexWorkflowSteps($workflowId)
    {
        $steps = WorkflowStep::with('outputs.product')
            ->where('workflow_template_id', $workflowId)
            ->orderBy('step_order')
            ->get();
        return response()->json($steps);
    }

    public function storeWorkflowStep(Request $request, $workflowId)
    {
        // Ensure template exists
        WorkflowTemplate::findOrFail($workflowId);

        $data = $request->validate([
            'name'          => 'required|string',
            'step_order'    => 'required|integer|min:0',
            'estimated_time'=> 'nullable|integer|min:0',
            'labor_cost'    => 'nullable|numeric|min:0',
            'settings_json' => 'nullable|array',
        ]);
        $data['workflow_template_id'] = $workflowId;
        $step = WorkflowStep::create($data);
        return response()->json(['message' => 'Workflow step created', 'step' => $step]);
    }

    public function updateWorkflowStep(Request $request, $id)
    {
        $step = WorkflowStep::findOrFail($id);
        $data = $request->validate([
            'name'          => 'sometimes|string',
            'step_order'    => 'sometimes|integer|min:0',
            'estimated_time'=> 'nullable|integer|min:0',
            'labor_cost'    => 'nullable|numeric|min:0',
            'settings_json' => 'nullable|array',
        ]);
        $step->update($data);
        return response()->json(['message' => 'Workflow step updated', 'step' => $step]);
    }

    public function deleteWorkflowStep($id)
    {
        WorkflowStep::destroy($id);
        return response()->json(['message' => 'Workflow step deleted']);
    }

    // ─────────────────────────────────────────
    //  STEP OUTPUTS
    // ─────────────────────────────────────────
    public function storeStepOutput(Request $request, $stepId)
    {
        WorkflowStep::findOrFail($stepId);
        $data = $request->validate([
            'output_product_id' => 'required|integer',
            'output_type'       => 'required|in:GOOD,SCRAP,REWORK,BYPRODUCT',
            'qty'               => 'required|integer|min:0',
            'defect_qty'        => 'nullable|integer|min:0',
        ]);
        $data['workflow_step_id'] = $stepId;
        $output = StepOutput::create($data);
        return response()->json(['message' => 'Step output created', 'output' => $output]);
    }

    public function updateStepOutput(Request $request, $id)
    {
        $output = StepOutput::findOrFail($id);
        $data = $request->validate([
            'output_type' => 'sometimes|in:GOOD,SCRAP,REWORK,BYPRODUCT',
            'qty'         => 'sometimes|integer|min:0',
            'defect_qty'  => 'nullable|integer|min:0',
        ]);
        $output->update($data);
        return response()->json(['message' => 'Step output updated', 'output' => $output]);
    }

    public function deleteStepOutput($id)
    {
        StepOutput::destroy($id);
        return response()->json(['message' => 'Step output deleted']);
    }

    // ─────────────────────────────────────────
    //  PRODUCT‑STEP LINKS (legacy – kept for compatibility)
    // ─────────────────────────────────────────
    public function getProductSteps($productId)
    {
        $links = ProductStepLink::with('step')
            ->where('product_id', $productId)
            ->orderBy('step_order')
            ->get();
        return response()->json($links);
    }

    public function addProductStep(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'step_id'    => 'required|integer',
            'step_order' => 'required|integer|min:0',
        ]);
        $link = ProductStepLink::create($data);
        return response()->json(['message' => 'Link created', 'link' => $link]);
    }

    public function updateProductStep(Request $request, $id)
    {
        $link = ProductStepLink::findOrFail($id);
        $link->update($request->validate(['step_order' => 'sometimes|integer|min:0']));
        return response()->json(['message' => 'Link updated', 'link' => $link]);
    }

    public function deleteProductStep($id)
    {
        ProductStepLink::destroy($id);
        return response()->json(['message' => 'Link deleted']);
    }
}
