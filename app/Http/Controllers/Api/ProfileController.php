<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\{Request, JsonResponse, Response};
use Illuminate\Support\Facades\{Hash, Validator};

class ProfileController extends Controller
{
    // GET /api/profile
    public function show(Request $request): JsonResponse
    {
        $u = $request->user();
        return response()->json(['success' => true, 'data' => [
            'id'    => $u->id,
            'name'  => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'role'  => $u->role,
            // photo is NOT sent here — fetch the binary from /api/me/photo
            // which is cacheable and doesn't bloat every JSON response.
            'has_photo' => !empty($u->photo),
            'photo_v'   => self::photoVersion($u),
        ]]);
    }

    /**
     * Short cache-buster string for a user's avatar — changes whenever the
     * stored photo changes. Based on updated_at (changes on every ->save())
     * plus a length suffix to catch same-second replacements. 10-14 bytes,
     * stable until the photo actually changes — no churn.
     */
    public static function photoVersion(?\App\Models\User $u): ?string
    {
        if (!$u || empty($u->photo)) return null;
        $t = $u->updated_at?->timestamp ?? 0;
        return $t . '-' . strlen($u->photo);
    }

    /**
     * GET /api/me/photo — binary stream of the current user's avatar. Mime
     * is extracted from the stored data-URI prefix (png | jpg | gif | webp
     * — matches what ::photo() accepts above). Sends ETag for the version;
     * returns 304 if the client's If-None-Match matches, so repeat hits
     * after the browser cache window are near-free. Cache-Control is
     * 'private' so no shared proxy serves one user's photo to another;
     * same reason the response is per-session, not per-URL.
     */
    public function mePhoto(Request $request): Response
    {
        $u = $request->user();
        if (!$u || empty($u->photo)) {
            return response('', 404);
        }
        $data = $u->photo;
        // Accepted mimes mirror the validation in ::photo() — png/jpe?g/gif/webp.
        if (!preg_match('/^data:(image\/(?:png|jpe?g|gif|webp));base64,(.+)$/', $data, $m)) {
            return response('', 500);
        }
        $mime  = $m[1];
        $bytes = base64_decode($m[2], true);
        if ($bytes === false) return response('', 500);

        // ETag: stable while the photo + user row don't change. Weak ETag so
        // the server is free to tweak encoding later without a mismatch.
        $etag = 'W/"' . md5(self::photoVersion($u)) . '"';
        if (trim((string) $request->header('If-None-Match')) === $etag) {
            return response('', 304)->header('ETag', $etag)->header('Cache-Control', 'private, max-age=86400');
        }

        return response($bytes, 200)
            ->header('Content-Type', $mime)
            ->header('Content-Length', (string) strlen($bytes))
            ->header('ETag', $etag)
            // 24h: safe because the URL already carries ?v=photo_v which busts
            // on every update, so there's no risk of a stuck stale avatar.
            ->header('Cache-Control', 'private, max-age=86400');
    }

    // PUT /api/profile — update own name + phone
    public function update(Request $request): JsonResponse
    {
        // Only the Finance Admin may edit personal info (name/phone). Branch managers &
        // viewers can change ONLY their photo and password — and email is never editable.
        $u = $request->user();
        if (!$u->isFinanceAdmin()) {
            return response()->json(['success'=>false,'message'=>'Only the Finance Admin can edit personal info.'], 403);
        }

        $v = Validator::make($request->all(), [
            'name'  => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
        ]);
        if ($v->fails()) return response()->json(['success'=>false,'errors'=>$v->errors()], 422);

        $u->name  = trim($request->name);
        $u->phone = $request->phone ?: null;
        $u->save();

        return response()->json(['success'=>true,'message'=>'Profile updated','data'=>[
            'name'=>$u->name,'phone'=>$u->phone,
        ]]);
    }

    // POST /api/profile/photo — store avatar as a data-URL (base64)
    public function photo(Request $request): JsonResponse
    {
        $v = Validator::make($request->all(), ['photo' => 'required|string']);
        if ($v->fails()) return response()->json(['success'=>false,'errors'=>$v->errors()], 422);

        $photo = $request->photo;
        // Only accept image data URLs, cap at ~2.7MB of base64 (~2MB image)
        if (! preg_match('/^data:image\/(png|jpe?g|gif|webp);base64,/', $photo)) {
            return response()->json(['success'=>false,'message'=>'Invalid image format'], 422);
        }
        if (strlen($photo) > 2_800_000) {
            return response()->json(['success'=>false,'message'=>'Image too large (max ~2MB)'], 422);
        }

        $u = $request->user();
        $u->photo = $photo;
        $u->save();

        // Client needs photo_v to update the sidebar <img src="…?v=…"> so the
        // new avatar appears immediately without a page reload. We do NOT echo
        // the full base64 payload back — the client used to replace the inline
        // bytes in CURRENT_USER.photo, but the new flow fetches the binary
        // separately from /api/me/photo and only needs the version string.
        return response()->json([
            'success'   => true,
            'message'   => 'Photo updated',
            'photo_v'   => self::photoVersion($u),
            'has_photo' => true,
        ]);
    }

    // DELETE /api/profile/photo
    public function removePhoto(Request $request): JsonResponse
    {
        $u = $request->user();
        $u->photo = null;
        $u->save();
        return response()->json([
            'success'   => true,
            'message'   => 'Photo removed',
            'has_photo' => false,
            'photo_v'   => null,
        ]);
    }

    // PUT /api/profile/password — change own password
    public function password(Request $request): JsonResponse
    {
        $v = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);
        if ($v->fails()) return response()->json(['success'=>false,'errors'=>$v->errors()], 422);

        $u = $request->user();
        if (! Hash::check($request->current_password, $u->password)) {
            return response()->json(['success'=>false,'message'=>'Current password is incorrect'], 422);
        }
        $u->password = Hash::make($request->password);
        $u->save();

        return response()->json(['success'=>true,'message'=>'Password changed']);
    }
}
