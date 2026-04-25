<?php

return [

    'crud' => [
        'add_record'    => 'Successfully Added !',
        'update_record' => 'Successfully Updated !',
        'delete_record' => 'This record has been succesfully deleted!',
        'restore_record' => 'This record has been succesfully Restored!',
        'merge_record'  => 'This record has been succesfully Merged!',
        'approve_record' => 'Record Successfully Approved !',
        'status_update' => 'Status successfully updated!',

        // subscription package delete but package is taken by user
        'subscription_plan_taken' => 'Subscription Plan cannot be deleted because it is already taken by users.',

        // remove profile image:
        'profile' => [
            'update_image' => 'Profile image updated Successfully',
            'remove_image' => 'Profile image removed Successfully',
            'profile_image_not_found' => 'Profile image not found',
            'onceClickedRecordDeleted' => 'Do you want to remove profile image ?',
            'portfolio_upload_success' => 'Portfolio image uploaded successfully',
            'update_request_sent' => 'Profile update request sent for approval',
            'already_update_sent' => 'You already have a pending profile update request',
            'profile_image_not_uploaded' => "Profile is not uploaded"
        ]
    ],

    'account_deactivate' => 'Your account has been deactivated.',
    'access_denied'      => 'Access denied. You are not allowed to login here.',
    'account_ban'      => 'Your account has been banned. Please contact admin',
    'logout_confirmation' => 'Are you sure you want to logout?',

    'unable_to_add_blank_field' => 'Sorry, Unable to add a blank field in',
    'data_already_exists' => 'Sorry, You cannot create new with the same name so use existing.',
    'socail_user_not_found' => 'Socail User Account not found. Please register',

    'areYouSure' => 'Are you sure you want to delete this record?',
    'areYouSureapprove' => 'Are you sure you want to Approve this record?',
    'areYouSurerestore' => 'Are you sure you want to Restore this Database? It will delete your current database.',
    'deletetitle' => 'Delete Confirmation',
    'restoretitle' => 'Restore Confirmation',
    'approvaltitle' => 'Approval Confirmation',
    'areYouSureRestore' => 'Are you sure you want to restore this record?',
    'error_message'   => 'Something went wrong....please try again later!',
    'has_equipment_error' => 'Cannot delete this equipment category because it has associated equipment.',
    'has_user_error' => 'Cannot delete this role because it has associated users.',
    'no_record_found' => 'No Records Found!',
    'suspened' => "Your account has been suspened!",
    'invalid_email' => 'Invalid Email',
    'invalid_otp' => 'Invalid OTP',
    'invalid_pin' => 'Invalid PIN',
    'wrong_credentials' => 'These credentials do not match our records!',
    'not_activate' => 'Your account is not activated.',
    'otp_sent_email' => 'We have successfully sent OTP on your Registered Email',
    'expire_otp' => 'OTP has been Expired',
    'verified_otp' => 'OTP successfully Verified.',
    'invalid_token_email' => 'Invalid Token or Email!',
    'success' => 'Success',
    'register_success' => 'Your account created successfully! Please wait for the approval!',
    'register_user' => 'Your account created successfully!',
    'login_success' => 'You have logged in successfully!',
    'logout_success' => 'Logged out successfully!',
    'warning_select_record' => 'Please select at least one record',
    'required_role' => "User with the specified email doesn't have the required role.",

    'invalid_token'                 => 'Your access token has been expired. Please login again.',
    'not_authorized'                => 'Not Authorized to access this resource',
    'unautherized_role' => 'Role unauthorized',
    'not_found'                     => 'Not Found!',
    'endpoint_not_found'            => 'Endpoint not found',
    'resource_not_found'            => 'Resource not found',
    'token_invalid'                 => 'Token is invalid',
    'unexpected'                    => 'Unexpected Exception. Try later',

    'data_retrieved_successfully'   => 'Data retrieved successfully',
    'record_retrieved_successfully' => 'Record retrieved successfully',
    'record_created_successfully'   => 'Record created successfully',
    'record_updated_successfully'   => 'Record updated successfully',
    'record_deleted_successfully'   => 'Record deleted successfully',
    'password_updated_successfully' => 'Password updated successfully',

    'profile_updated_successfully'  => 'Profile updated successfully',
    'account_deactivate'            => 'Your account has been deactivated. Please contact the admin.',
    'user_account_deactivate'      => 'Your account has been deactivated.',

    'contact' => [
        'store' => [
            'success' => "Your message has been sent successfully. We will get back to you as soon as possible"
        ]
    ],
    'rating' => [
        'store' => [
            'success' => "Your feedback has been submitted successfully. We appreciate your time and effort in helping us improve our service."
        ]
    ],

    'notification' => [
        'not_found' => 'Notification not found',
        'mark_as_read' => 'Notification marked as read',
        'no_notification' => 'No notifications to clear!',
        'clear_notification' => 'All notifications have been cleared',
        'delete'             => 'Notification has been deleted successfully!',
    ],
    'notifications' => [
        // 'notification_all_read' => 'All notifications marked as read.',
        // 'notification_read' => 'Notification marked as read.',
        // 'notification_already_read' => 'Notification is already read.',
        // 'all_notifications_already_read' => 'All notifications are already read.',
        // 'all_notifications_marked_read' => 'All notifications are marked read.',

        'message_notification_title' => 'Message',
        'message_notification_body' => 'You have a new message from :sender',

        'login_approved_title' => 'Congratulations! You’re In!',
        'login_approved_body' => 'Your profile has been successfully reviewed and approved!',

        'login_rejected_title' => 'We’re sorry, Not Yet, But Soon',
        'login_rejected_body' => 'Your profile didn’t meet all the requirements during the admin review.',

        'approved_title' => 'Event Approved',
        'approved_body' => ':host has approved your event.',
        'luxury_night_title' => 'Luxury Night Reminder',
        'luxury_night_message' => 'Remember to attend the Luxury Night event at 7 PM.',

        // Host Sends to member
        'event_member_invite_title' => 'Event Invite',
        'event_member_invite_body'  => ':user has invited you to join the event ":event".',

        // Member Sends to Host
        'event_join_request_title' => 'Event Join Request',
        'event_join_request_body'  => ':user wants to join your event ":event".',

        'already_sent' => 'Scheduled Notification is already sent.',
        'already_cancelled' => 'Scheduled Notification is already cancelled.',

        // // When member accepts host invite
        // 'event_invite_request_accepted_title' => 'Invitation Accepted',
        // 'event_invite_request_accepted_body'  => ':user has accepted your event invitation for ":event".',

        // // When member declines host invite
        // 'event_invite_request_denied_title' => 'Invitation Declined',
        // 'event_invite_request_denied_body'  => ':user has declined your event invitation for ":event".',

        // // When host approves member join request
        // 'event_join_request_accepted_title' => 'Join Request Approved',
        // 'event_join_request_accepted_body'  => 'Your request to join the event ":event" has been approved.',

        // // When host denies member join request
        // 'event_join_request_denied_title' => 'Join Request Declined',
        // 'event_join_request_denied_body'  => 'Your request to join the event ":event" has been declined.',

        // **Member → Host**
        'event_invite_request_accepted_title' => 'Invitation Accepted',
        'event_invite_request_accepted_body'  => ':user has accepted your invitation for ":event".',

        'event_invite_request_denied_title'   => 'Invitation Declined',
        'event_invite_request_denied_body'    => ':user has declined your invitation for ":event".',


        // **Host → Member**
        'event_join_request_accepted_title' => 'Request Approved',
        'event_join_request_accepted_body'  => 'Your request to join ":event" has been approved.',
        
        'event_join_request_denied_title'   => 'Request Declined',
        'event_join_request_denied_body'    => 'Your request to join ":event" has been declined.',


        // Event Approved by Admin
        'event_approved_by_admin_title' => "Your Event Has Been Approved",
        'event_approved_by_admin_message' => "Your event “:event_name” has been approved by the admin. You can now manage participants and track event activity.",

        // Event Rejected by Admin
        'event_rejected_by_admin_title' => "Your Event Was Not Approved",
        'event_rejected_by_admin_message' => "Your event “:event_name” was not approved by the admin.",

        'master_unbanned_title' => 'Account Unbanned',
        'master_unbanned_message' => 'Your account ban has been lifted, you can now access your account.',
        'master_sub_unbanned_message' => 'Welcome back to Velvet Room. Thank you for subscribing. You are now visible to Learners.',
    ],
    'warning_messages' => [
        'milestone_not_selected' => "Please select Milestone"
    ],

    'register_messages' => [
        'send_otp' => "Otp send to verify phone number. Otp will expire after 5 minutes",
        'otp_expired' => "Otp Has been expired",
        'otp_invalid' => "Invalid OTP",
        'success' => "User registered successfully",
        'otp_verified' => "otp verified successfully",
        'otp_verified' => "otp verified successfully",
        'otp_verified' => "otp verified successfully",
        'otp_verified' => "otp verified successfully",
    ],
    'account_approval'      => 'your account is under approval. Please continue to browse our website.',
    'account_rejected'      => 'your account is rejected.',
    'register_success_email_verify' => "Registration successful. Please check your email for verification link",

    'email_verify' => [
        'parameter_missing' => "Their are some parameter is missing",
        'link_expire' => "Email verification link has been expired",
        'invalid_link' => "Email verification link invalid",
        'already_verified' => "Email already verified",
        'email_verified' => "Email verified successfully",
        'resend_link' => "Verification link has been resent to your email address"
    ],
    'equipment_not_found' => 'Equipment not found',
    'partner_not_found' => 'Partner not found',
    'enquiry_success' => 'Your inquiry has been sent successfully',

    // Subscription Messages
    'subscribe_success' => 'You have subscribed successfully.',
    'subscribe_cancel' => 'You have cancelled your subscription successfully.',
    'only_host_can_buy_plan' => 'Only hosts are allowed to buy a subscription plan.',
    'payment_failed' => 'Payment was not successful. Please try again.',
    'email_exists' => 'This email is already subscribed.',
    'user_not_found' => 'User not found.',


    'logout' => [
        'success' => 'Logged out successfully',
        'error' => 'Failed to logout, please try again.'
    ],

    'old_password_incorrect' => 'Old Password is incorrect',
    'review_success' => 'Thank you! Your review has been submitted and is pending approval.',
    'review_updated_successfully' => 'Review Updated Successfully',
    'review_deleted_successfully' => 'Review Deleted Successfully',

    'pending_review_message' => 'Your update request has been submitted and is pending admin review. You will be notified once it is approved or rejected.',
    'cannot_edit_pending_review_event' => 'Cannot edit event while it is pending review.',

    'email_not_verified' => 'Your email address is not verified. Please verify your email to continue.',
    'email_not_verified_sent_link' => 'Your email address is not verified. A new verification link has been sent to your email.',

    'become_partner_request_success' => 'Your request to become partner has been submitted successfully. Please wait for the approval',
    'become_partner_already_request_sent' => 'You already have a pending become partner request',

    'review_required' => "The review field is required when rating is less than 3.",
    'reject_popup_status_updated' => "Reject popup status updated successfully",
    'partner_denied' => "Your account is linked to our partner system. Please log in through the Partner Portal to continue.",

    'already_reviewed_partner' => "You've already submitted a review for this partner",
    'already_reviewed_website' => "You've already submitted a review for this platform",

    'media_type_required' => 'The social media type is required',

    'customer_not_found' => 'Select customer not found',
    'host_can_buy_plan' => 'Only host can buy subscription plans.',
    'already_subscribed_plan' => "You have already subscribed to this plan.",
    'subscription_payment_added' => 'Subscription & Payment Added Successfully',
    'already_subscribed_plan' => "You have already subscribed to this plan.",
    'no_subscription_history' => 'No subscription history found for this plan.',
    'subscription_cancelled' => 'Your Auto-renew subscription has been cancelled successfully.',

    'event_category' => [
        'has_event_error' => "Cannot delete this category because it has associated events",
        'has_event_rule_error' => "Cannot delete this category because it has associated event rules",
        'has_event_offer_error' => "Cannot delete this category because it has associated event offers",
    ],

    // Only condidtions
    'only_host_access' => 'Only hosts are allowed to perform this resource.',
    'only_member_access' => 'Only members are allowed to perform this resource.',
    'only_guest_access' => 'Only guests are allowed to perform this resource.',
    'only_admin_access' => 'Only admins are allowed to perform this resource.',

    // 'member_management' => [
    'add_vip_title'   => 'Add this member as VIP?',
    'add_vip_text'    => 'This will mark the member as VIP.',
    'remove_vip_title' => 'Remove VIP status?',
    'remove_vip_text' => 'This will remove VIP status from the member.',
    'vip_added_success' => 'Member marked as VIP successfully.',
    'vip_removed_success' => 'Member VIP status removed.',
    // ],

    'image_unavailable_error' => 'No Image Available',
    'images_unavailable_error' => 'No Images Available',
    'videos_unavailable_error' => 'No Videos Available',

    // Dashboard
    'invalid_qr_code' => 'Invalid QR Code',
    'event_date_missing' => 'Event date is not set',
    'event_coming_soon'  => 'Event is coming soon',
    'event_already_passed'=> 'Event has already passed',
    'event_has_started' => 'Event has already started',
    
    'try_again' => 'Please try again later.',

    // SweetAlert - Event Deletion
    "swl_event_confirm_delete" =>  "All invites or requests are removed from this actions, that cannot be restored",

    // SweetAlert - Event Approval
    'swl_event_confirm_title' => 'Are you sure you want to :action this event?',
    'swl_event_confirm_text'  => 'This action will mark the event as :status.',

    // SweetAlert - Event Content Approval
    'swl_event_content_confirm_title' => 'Are you sure you want to :action this content?',
    'swl_event_content_confirm_text'  => 'This action will mark the event content as :status.',

    // SweetAlert - Feature Image
    'swl_event_feature_image_required' => 'Feature image required',
    'swl_event_feature_image_required_text'  => 'Please select a featured (main) image. Click on any image above to select it.',




];
