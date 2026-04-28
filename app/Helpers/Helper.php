<?php

use App\Domains\Core\Setting\Models\Setting;
use App\Domains\Core\Upload\Models\Uploads;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str as Str;
use App\Notifications\SendNotification;
use App\Domains\Core\User\Models\User;
use App\Mail\GeneralNotificationMail;
use Illuminate\Support\Facades\Log;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Http;


if (!function_exists('printr')) {
	function printr($data)
	{
		echo "<pre>";
		print_r($data);
		echo "</pre>";
		die;
	}
}

if (!function_exists('getCommonValidationRuleMsgs')) {
	function getCommonValidationRuleMsgs()
	{
		return [
			'currentpassword.required' => 'The current password is required.',
			'password.required' => 'The new password is required.',
			'password.min' => 'The new password must be at least 8 characters',
			'password.different' => 'The new password and current password must be different.',
			'password.confirmed' => 'The password confirmation does not match.',
			'password_confirmation.required' => 'The new password confirmation is required.',
			'password_confirmation.min' => 'The new password confirmation must be at least 8 characters',
			'email.required' => 'Please enter email address.',
			'email.email' => 'Email is not valid. Enter email address for example test@gmail.com',
			'email.exists' => "Please Enter Valid Registered Email!",
			'password_confirmation.same' => 'The confirm password and new password must match.',

			'password.regex' => 'The :attribute must be at least 8 characters and contain at least one uppercase character, one number, and one special character.',
			'password.regex' => 'The :attribute must be at least 8 characters and contain at least one uppercase character, one number, and one special character.',
		];
	}
}

if (!function_exists('generateRandomString')) {
	function generateRandomString($length = 20)
	{
		$randomString = Str::random($length);
		return $randomString;
	}
}

if (!function_exists('getWithDateTimezone')) {
	function getWithDateTimezone($date)
	{
		$newdate = Carbon::parse($date)->setTimezone(config('app.timezone'))->format('d-m-Y H:i:s');
		return $newdate;
	}
}

if (!function_exists('uploadImage')) {
	/**
	 * Upload Image.
	 *
	 * @param array $input
	 *
	 * @return array $input
	 */
	function uploadImage($directory, $file, $folder, $type = "profile", $fileType = "jpg", $actionType = "save", $uploadId = null, $orientation = null, $isFeatured = 0)
	{
		$oldFile = null;
		if ($actionType == "save") {
			$upload               		= new Uploads;
		} else {
			$upload               		= Uploads::find($uploadId);
			$oldFile = $upload->file_path;
		}

		$mime = $file->getMimeType();

		if (Str::startsWith($mime, 'image/')) {
			$fileType = 'image';
		} elseif (Str::startsWith($mime, 'video/')) {
			$fileType = 'video';
		} elseif (Str::startsWith($mime, 'audio/')) {
			$fileType = 'audio';
		} else {
			$fileType = 'document';
		}

		$upload->file_path      	= $file->store($folder, 'public');
		$upload->extension      	= $file->getClientOriginalExtension();
		$upload->original_file_name = $file->getClientOriginalName();
		$upload->type 				= $type;
		$upload->file_type 			= $fileType;
		$upload->orientation 		= $orientation;
		$upload->is_featured 		= $isFeatured;
		$response             		= $directory->uploads()->save($upload);
		// delete old file
		if ($oldFile) {
			Storage::disk('public')->delete($oldFile);
		}

		return $upload;
	}
}

if (!function_exists('deleteFile')) {
	/**
	 * Destroy Old Image.	 *
	 * @param int $id
	 */
	function deleteFile($upload_id)
	{
		$upload = Uploads::find($upload_id);
		Storage::disk('public')->delete($upload->file_path);
		$upload->delete();
		return true;
	}
}


if (!function_exists('getSetting')) {
	function getSetting($key)
	{
		$result = null;
		$setting = Setting::where('key', $key)->where('status', 1)->first();

		if (!$setting) {
			return null;
		}

		if ($setting->type == 'image') {
			$result = $setting->image_url;
		} elseif ($setting->type == 'file') {
			$result = $setting->doc_url;
		} elseif ($setting->type == 'json') {
			$result = $setting->value ? json_decode($setting->value, true) : null;
		} else {
			$result = $setting->value;
		}

		return $result;
	}
}



if (!function_exists('str_limit_custom')) {
	/**
	 * Limit the number of characters in a string.
	 *
	 * @param  string  $value
	 * @param  int  $limit
	 * @param  string  $end
	 * @return string
	 */
	function str_limit_custom($value, $limit = 100, $end = '...')
	{
		return \Illuminate\Support\Str::limit($value, $limit, $end);
	}
}

if (!function_exists('getSvgIcon')) {
	function getSvgIcon($icon)
	{
		return view('components.svg-icons', ['icon' => $icon])->render();
	}
}

if (!function_exists('dateFormat')) {
	function dateFormat($date, $format = '')
	{
		$startDate = Carbon::parse($date);
		$formattedDate = $startDate->format($format);
		return $formattedDate;
	}
}

if (!function_exists('generateSlug')) {

	function generateSlug($name, $tableName, $ignoreId = null)
	{
		// Convert the name to a slug
		$slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $name));

		// Ensure no multiple hyphens
		$slug = preg_replace('/-+/', '-', $slug);

		// Trim hyphens from both ends
		$slug = trim($slug, '-');

		// Ensure the slug is unique
		$originalSlug = $slug;
		$count = 1;

		$query = DB::table($tableName)->where('slug', $slug)->whereNull('deleted_at');

		// Ignore the current record if updating
		if ($ignoreId) {
			$query->where('id', '!=', $ignoreId);
		}

		while ($query->exists()) {
			$slug = "{$originalSlug}-{$count}";
			$count++;

			// Update the query to check for the new slug
			$query = DB::table($tableName)->where('slug', $slug)->whereNull('deleted_at');
			if ($ignoreId) {
				$query->where('id', '!=', $ignoreId);
			}
		}

		return $slug;
	}
}

if (!function_exists('PaginationSettings')) {
	function PaginationSettings(string $module): array
	{
		$defaultOptions = [10, 25, 50, 100];
		$value = (int)(getSetting($module) ?? 10);

		$allOptions = collect($defaultOptions)
			->push($value)
			->unique()
			->sort()
			->values();

		return [
			'pageLength' => $value,
			'lengthMenu' => [
				$allOptions->all(),                               // numeric
				$allOptions->map(fn($v) => (string) $v)->all(),   // string
			],
		];
	}
}

if (!function_exists('customNumberFormat')) {
	function customNumberFormat($num)
	{
		$isNegative = $num < 0;
		$num = abs($num); // work with absolute value

		$num = number_format($num, 2, '.', '');
		$x = explode('.', $num);
		$x1 = $x[0];
		$x2 = $x[1];
		$last3 = substr($x1, -3);
		$restUnits = substr($x1, 0, -3);
		if ($restUnits != '') {
			$last3 = ',' . $last3;
		}
		$res = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $restUnits) . $last3;

		$formatted = config('constant.currency_symbol') . $res . "." . $x2;

		// Add negative sign in front of currency symbol
		return $isNegative ? '-' . $formatted : $formatted;
	}
}


if (!function_exists('sendUserNotification')) {
	function sendUserNotification($userId, $title, $message, $type = null, $url = null, $sendMail = false, $extraData = [])
	{
		Log::info("🔔 sendUserNotification called", [
			'userId' => $userId,
			'title' => $title,
			'message' => $message,
			'type' => $type,
			'url' => $url,
			'sendMail' => $sendMail,
			'extraData' => $extraData,
		]);

		$user = User::find($userId);

		if (!$user) {
			Log::warning("❌ User not found for ID: $userId");
			return;
		}

		if (!is_array($extraData)) {
			$extraData = [];
		}

		// Use translation with placeholders
		$title = \Lang::has("messages.notifications.$title")? __("messages.notifications.$title", $extraData) : $title;

		$message = \Lang::has("messages.notifications.$message")? __("messages.notifications.$message", $extraData) : $message;

		$notificationData = array_merge([
			'title' => $title,
			'message' => $message,
			'type' => $type,
			'url' => $url,
			'sendMail' => $sendMail
		], $extraData);

		//  Laravel notification (database + optional mail)
		try {
			$user->notify(new \App\Notifications\SendNotification(
				$notificationData['title'],
				$notificationData['message'],
				$notificationData['type'],
				$notificationData['url'],
				$notificationData['sendMail'],
				$extraData,
				$extraData['sender_id'] ?? null
			));
			Log::info("✅ Notification sent using notify()");
		} catch (\Exception $e) {
			Log::error("❌ Failed to send Laravel notification: " . $e->getMessage());
		}

		//  Firebase push notification
		try {
			$firebase = app(\App\Services\FirebaseService::class);

			if (!empty($user->device_token)) {
				$payload = array_merge([
					'type' => $notificationData['type'] ?? 'general',
					'url'  => $notificationData['url'] ?? '',
				], $extraData);

				$firebase->sendToDevice(
					$user->device_token,
					$notificationData['title'],
					$notificationData['message'],
					$payload
				);

				Log::info("✅ FCM sent to user ID: {$user->id}");
			} else {
				Log::warning("⚠️ No device token for user ID: {$user->id}");
			}
		} catch (\Exception $e) {
			Log::error("❌ FCM Notification Failed: " . $e->getMessage());
		}

		//  NEW: Send email (only if $sendMail = true)
		if ($sendMail && !empty($user->email)) {
			try {
				Mail::to($user->email)->queue(new GeneralNotificationMail($notificationData));
				Log::info("📧 Email sent to {$user->email}");
			} catch (\Exception $e) {
				Log::error("❌ Failed to send email: " . $e->getMessage());
			}
		}
	}
}



if (!function_exists('getInstaProfile')) {
	/**
	 * Call any API endpoint with access token.
	 *
	 * @param string $url         The API endpoint URL
	 * @param string $accessToken The access token for authentication
	 * @return array|null
	 */

	function getInstaProfile(string $url, string $accessToken): ?array
	{
		try {
			$response = Http::withHeaders([
				'access_token' => $accessToken,
			])->get($url);

			if ($response->successful()) {
				return $response->json();
			}

			return [
				'error' => true,
				'status' => $response->status(),
				'message' => $response->body(),
			];
		} catch (\Exception $e) {
			return [
				'error' => true,
				'message' => $e->getMessage(),
			];
		}
	}
}

// if (!function_exists('removeTrailingZeros')) {
//     function removeTrailingZeros($value)
//     {
//         if ($value === null || $value === '') {
//             return $value;
//         }

//         return rtrim(rtrim((string) $value, '0'), '.');
//     }
// }

if (!function_exists('formatPrice')) {
	function formatPrice($price, $currency = null)
	{
		if ($price === null || $price === '') {
			return '-';
		}

		// Remove trailing zeros (.00, .0)
		$formatted = rtrim(
			rtrim(number_format((float) $price, 2, '.', ''), '0'),
			'.'
		);

		if ($currency) {
			return $formatted . ' ' . config('constant.currencySymbols.' . $currency, $currency);
		}

		return $formatted;
	}
}

if (!function_exists('normalize_social_handle')) {
    function normalize_social_handle(?string $handle): ?string
    {
        if (empty($handle)) {
            return null;
        }

        $handle = trim($handle);

        return str_starts_with($handle, '@')
            ? $handle
            : '@' . $handle;
    }
}

if (!function_exists('formatHours')) {
    function formatHours($decimalHours = 0): string
    {
        $decimalHours = (float) $decimalHours;

        $totalMinutes = round($decimalHours * 60);

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        return sprintf('%02d:%02d', $hours, $minutes);
    }
}


